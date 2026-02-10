import os
from flask import Flask
from flask_sqlalchemy import SQLAlchemy
from flask_bcrypt import Bcrypt
from flask_login import LoginManager
from flask_migrate import Migrate
from sqlalchemy import create_engine, text

# Create database if not exists
engine = create_engine('mysql://root:@localhost', echo=False)
with engine.connect() as conn:
    conn.execute(text("CREATE DATABASE IF NOT EXISTS jobmatch CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci"))
    conn.commit()

app = Flask(__name__)
app.config['SECRET_KEY'] = 'your-secret-key-here'
app.config['SQLALCHEMY_DATABASE_URI'] = 'sqlite:///jobmatch.db'
app.config['SQLALCHEMY_TRACK_MODIFICATIONS'] = False
app.config['UPLOAD_FOLDER'] = os.path.join(app.root_path, 'uploads')

db = SQLAlchemy(app)
bcrypt = Bcrypt(app)
login_manager = LoginManager(app)
login_manager.login_view = 'login'
migrate = Migrate(app, db)

from models import User

@login_manager.user_loader
def load_user(user_id):
    return User.query.get(int(user_id))
