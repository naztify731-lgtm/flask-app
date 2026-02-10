from config import db, bcrypt
from flask_login import UserMixin

class User(db.Model, UserMixin):
    id = db.Column(db.Integer, primary_key=True)
    name = db.Column(db.String(100), nullable=False)
    email = db.Column(db.String(255), unique=True, nullable=False)
    password = db.Column(db.String(255), nullable=False)
    user_type = db.Column(db.Enum('user', 'employee', 'admin'), nullable=False, default='user')
    disability = db.Column(db.String(255))
    profile_photo = db.Column(db.String(255))
    resume = db.Column(db.String(255))
    logo = db.Column(db.String(255))
    ssm_certificate = db.Column(db.String(255))
    id_proof = db.Column(db.String(255))
    created_at = db.Column(db.DateTime, default=db.func.current_timestamp())

    def set_password(self, password):
        self.password = bcrypt.generate_password_hash(password).decode('utf-8')

    def check_password(self, password):
        return bcrypt.check_password_hash(self.password, password)
