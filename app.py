from flask import Flask, render_template, request, redirect, url_for, flash, session, jsonify, send_from_directory
from config import app, db, bcrypt
from models import User
from werkzeug.utils import secure_filename
import os
from flask_login import login_user, logout_user, login_required, current_user

with app.app_context():
    db.create_all()

@app.route('/')
def home():
    if 'user_id' in session:
        user_type = session.get('user_type')
        if user_type == 'admin':
            return redirect(url_for('admin'))
        else:
            return redirect(url_for('website'))
    return render_template('guest.html')

@app.route('/login', methods=['GET', 'POST'])
def login():
    if request.method == 'POST':
        email = request.form.get('email')
        password = request.form.get('password')

        if not email or not password:
            if request.headers.get('X-Requested-With') == 'XMLHttpRequest':
                return jsonify({'success': False, 'message': 'Please enter both email and password.'}), 400
            flash('Please enter both email and password.', 'error')
            return redirect(url_for('login'))

        user = User.query.filter_by(email=email).first()
        if user and user.check_password(password):
            session['user_id'] = user.id
            session['user_name'] = user.name
            session['user_type'] = user.user_type
            session['logged_in'] = True

            if request.headers.get('X-Requested-With') == 'XMLHttpRequest':
                return jsonify({'success': True, 'user_type': user.user_type})

            if user.user_type == 'admin':
                return redirect(url_for('admin'))
            else:
                return redirect(url_for('website'))
        else:
            if request.headers.get('X-Requested-With') == 'XMLHttpRequest':
                return jsonify({'success': False, 'message': 'Invalid email or password.'}), 401
            flash('Invalid email or password.', 'error')
            return redirect(url_for('login'))

    return render_template('login.html')

@app.route('/register', methods=['GET', 'POST'])
def register():
    if request.method == 'POST':
        name = request.form.get('name')
        email = request.form.get('email')
        password = request.form.get('password')
        user_type = request.form.get('user_type', 'user')
        disability = request.form.get('disability')

        if not name or not email or not password:
            if request.headers.get('X-Requested-With') == 'XMLHttpRequest':
                return jsonify({'success': False, 'message': 'Name, email, and password are required.'}), 400
            flash('Name, email, and password are required.', 'error')
            return redirect(url_for('register'))

        if User.query.filter_by(email=email).first():
            if request.headers.get('X-Requested-With') == 'XMLHttpRequest':
                return jsonify({'success': False, 'message': 'Email already registered.'}), 400
            flash('Email already registered.', 'error')
            return redirect(url_for('register'))

        user = User(name=name, email=email, user_type=user_type, disability=disability)
        user.set_password(password)

        # Handle file uploads
        upload_folder = app.config['UPLOAD_FOLDER']
        if not os.path.exists(upload_folder):
            os.makedirs(upload_folder)

        if 'profile' in request.files:
            file = request.files['profile']
            if file and file.filename:
                filename = secure_filename(file.filename)
                file_path = os.path.join(upload_folder, filename)
                file.save(file_path)
                user.profile_photo = f'uploads/{filename}'

        if 'resume' in request.files:
            file = request.files['resume']
            if file and file.filename:
                filename = secure_filename(file.filename)
                file_path = os.path.join(upload_folder, filename)
                file.save(file_path)
                user.resume = f'uploads/{filename}'

        if 'logo' in request.files:
            file = request.files['logo']
            if file and file.filename:
                filename = secure_filename(file.filename)
                file_path = os.path.join(upload_folder, filename)
                file.save(file_path)
                user.logo = f'uploads/{filename}'

        if 'ssm' in request.files:
            file = request.files['ssm']
            if file and file.filename:
                filename = secure_filename(file.filename)
                file_path = os.path.join(upload_folder, filename)
                file.save(file_path)
                user.ssm_certificate = f'uploads/{filename}'

        if 'id_proof' in request.files:
            file = request.files['id_proof']
            if file and file.filename:
                filename = secure_filename(file.filename)
                file_path = os.path.join(upload_folder, filename)
                file.save(file_path)
                user.id_proof = f'uploads/{filename}'

        try:
            db.session.add(user)
            db.session.commit()
            if request.headers.get('X-Requested-With') == 'XMLHttpRequest':
                return jsonify({'success': True, 'message': 'Registration successful! You can now login.', 'user_type': user_type})
            flash('Registration successful! You can now login.', 'success')
            return redirect(url_for('login'))
        except Exception as e:
            db.session.rollback()
            if request.headers.get('X-Requested-With') == 'XMLHttpRequest':
                return jsonify({'success': False, 'message': 'Registration failed. Please try again.'}), 500
            flash('Registration failed. Please try again.', 'error')
            return redirect(url_for('register'))

    return render_template('register_form.html')

@app.route('/admin')
@login_required
def admin():
    if current_user.user_type != 'admin':
        return redirect(url_for('website'))
    return render_template('admin.html')

@app.route('/website')
@login_required
def website():
    return render_template('website.html')

@app.route('/logout', methods=['POST'])
def logout():
    session.clear()
    logout_user()
    return redirect(url_for('home'))

@app.route('/uploads/<filename>')
def uploaded_file(filename):
    return send_from_directory(app.config['UPLOAD_FOLDER'], filename)

if __name__ == '__main__':
    app.run(debug=True)
