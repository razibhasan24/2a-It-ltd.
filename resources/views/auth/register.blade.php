<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Purchase Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .register-card {
            width: 100%;
            max-width: 450px;
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            overflow: hidden;
        }
        
        .register-header {
            background: linear-gradient(135deg, #2c3e50 0%, #3498db 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }
        
        .register-body {
            padding: 30px;
        }
        
        .form-control {
            padding: 12px 15px;
            border-radius: 8px;
            border: 1px solid #ddd;
            transition: all 0.3s;
        }
        
        .form-control:focus {
            border-color: #3498db;
            box-shadow: 0 0 0 0.2rem rgba(52, 152, 219, 0.25);
        }
        
        .btn-register {
            background: linear-gradient(135deg, #2c3e50 0%, #3498db 100%);
            border: none;
            color: white;
            padding: 12px;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s;
            width: 100%;
        }
        
        .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        
        .register-footer {
            text-align: center;
            padding: 20px;
            color: #666;
            border-top: 1px solid #eee;
        }
        
        .input-group-text {
            background-color: #f8f9fa;
            border-right: none;
        }
        
        .form-control.with-icon {
            border-left: none;
        }
        
        .password-strength {
            height: 5px;
            margin-top: 5px;
            border-radius: 3px;
            transition: all 0.3s;
        }
        
        .strength-weak {
            background-color: #dc3545;
            width: 25%;
        }
        
        .strength-medium {
            background-color: #ffc107;
            width: 50%;
        }
        
        .strength-strong {
            background-color: #28a745;
            width: 75%;
        }
        
        .strength-very-strong {
            background-color: #20c997;
            width: 100%;
        }
        
        .terms-checkbox {
            margin-bottom: 15px;
        }
        
        .terms-link {
            color: #3498db;
            text-decoration: none;
        }
        
        .terms-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="register-card">
        <div class="register-header">
            <h3>
                <i class="fas fa-shopping-cart me-2"></i>
                Purchase System
            </h3>
            <p class="mb-0">Create your account</p>
        </div>
        
        <div class="register-body">
            @if($errors->any())
                <div class="alert alert-danger">
                    @foreach($errors->all() as $error)
                        <p class="mb-1">{{ $error }}</p>
                    @endforeach
                </div>
            @endif
            
            <form method="POST" action="{{ route('register') }}" id="registerForm">
                @csrf
                
                <div class="mb-3">
                    <label for="name" class="form-label">Full Name *</label>
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="fas fa-user"></i>
                        </span>
                        <input type="text" class="form-control with-icon" id="name" name="name" 
                               value="{{ old('name') }}" required autofocus placeholder="Enter your full name">
                    </div>
                    <div class="invalid-feedback" id="nameError"></div>
                </div>
                
                <div class="mb-3">
                    <label for="email" class="form-label">Email Address *</label>
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="fas fa-envelope"></i>
                        </span>
                        <input type="email" class="form-control with-icon" id="email" name="email" 
                               value="{{ old('email') }}" required placeholder="Enter your email">
                    </div>
                    <div class="invalid-feedback" id="emailError"></div>
                </div>
                
                <div class="mb-3">
                    <label for="password" class="form-label">Password *</label>
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="fas fa-lock"></i>
                        </span>
                        <input type="password" class="form-control with-icon" id="password" name="password" 
                               required placeholder="Create a password">
                        <span class="input-group-text" onclick="togglePassword('password')" style="cursor: pointer;">
                            <i class="fas fa-eye"></i>
                        </span>
                    </div>
                    <div class="password-strength" id="passwordStrength"></div>
                    <div class="invalid-feedback" id="passwordError"></div>
                    <small class="form-text text-muted">
                        Password must be at least 8 characters long and contain at least one uppercase letter, one lowercase letter, one number, and one special character.
                    </small>
                </div>
                
                <div class="mb-3">
                    <label for="password_confirmation" class="form-label">Confirm Password *</label>
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="fas fa-lock"></i>
                        </span>
                        <input type="password" class="form-control with-icon" id="password_confirmation" 
                               name="password_confirmation" required placeholder="Confirm your password">
                        <span class="input-group-text" onclick="togglePassword('password_confirmation')" style="cursor: pointer;">
                            <i class="fas fa-eye"></i>
                        </span>
                    </div>
                    <div class="invalid-feedback" id="passwordConfirmationError"></div>
                </div>
                
                <div class="mb-3">
                    <label for="phone" class="form-label">Phone Number</label>
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="fas fa-phone"></i>
                        </span>
                        <input type="tel" class="form-control with-icon" id="phone" name="phone" 
                               value="{{ old('phone') }}" placeholder="Enter your phone number">
                    </div>
                </div>
                
                <div class="mb-3">
                    <label for="company" class="form-label">Company Name</label>
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="fas fa-building"></i>
                        </span>
                        <input type="text" class="form-control with-icon" id="company" name="company" 
                               value="{{ old('company') }}" placeholder="Enter your company name">
                    </div>
                </div>
                
                <div class="mb-3 form-check terms-checkbox">
                    <input type="checkbox" class="form-check-input" id="terms" name="terms" required>
                    <label class="form-check-label" for="terms">
                        I agree to the <a href="#" class="terms-link">Terms of Service</a> and <a href="#" class="terms-link">Privacy Policy</a> *
                    </label>
                    <div class="invalid-feedback" id="termsError"></div>
                </div>
                
                <button type="submit" class="btn btn-register mb-3" id="registerBtn">
                    <i class="fas fa-user-plus me-2"></i> CREATE ACCOUNT
                </button>
                
                <div class="text-center">
                    <p class="mb-0">Already have an account? 
                        <a href="{{ route('login') }}">Sign in here</a>
                    </p>
                </div>
            </form>
        </div>
        
        <div class="register-footer">
            <p class="mb-0">
                <small>&copy; {{ date('Y') }} Purchase Management System. All rights reserved.</small>
            </p>
        </div>
    </div>

    <script>
        function togglePassword(fieldId) {
            const passwordInput = document.getElementById(fieldId);
            const eyeIcon = event.currentTarget.querySelector('i');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                eyeIcon.classList.remove('fa-eye');
                eyeIcon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                eyeIcon.classList.remove('fa-eye-slash');
                eyeIcon.classList.add('fa-eye');
            }
        }
        
        // Password strength indicator
        const passwordInput = document.getElementById('password');
        const passwordStrength = document.getElementById('passwordStrength');
        
        passwordInput.addEventListener('input', function() {
            const password = this.value;
            let strength = 0;
            
            // Check password length
            if (password.length >= 8) strength++;
            
            // Check for uppercase letters
            if (/[A-Z]/.test(password)) strength++;
            
            // Check for lowercase letters
            if (/[a-z]/.test(password)) strength++;
            
            // Check for numbers
            if (/[0-9]/.test(password)) strength++;
            
            // Check for special characters
            if (/[^A-Za-z0-9]/.test(password)) strength++;
            
            // Update strength indicator
            passwordStrength.className = 'password-strength';
            
            if (password.length === 0) {
                passwordStrength.style.width = '0%';
                passwordStrength.style.backgroundColor = 'transparent';
            } else if (strength <= 2) {
                passwordStrength.className += ' strength-weak';
            } else if (strength === 3) {
                passwordStrength.className += ' strength-medium';
            } else if (strength === 4) {
                passwordStrength.className += ' strength-strong';
            } else {
                passwordStrength.className += ' strength-very-strong';
            }
        });
        
        // Form validation
        document.getElementById('registerForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Reset errors
            resetErrors();
            
            let isValid = true;
            
            // Name validation
            const name = document.getElementById('name').value.trim();
            if (name.length < 2) {
                showError('nameError', 'Name must be at least 2 characters long');
                isValid = false;
            }
            
            // Email validation
            const email = document.getElementById('email').value.trim();
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(email)) {
                showError('emailError', 'Please enter a valid email address');
                isValid = false;
            }
            
            // Password validation
            const password = document.getElementById('password').value;
            const passwordRegex = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/;
            if (!passwordRegex.test(password)) {
                showError('passwordError', 'Password must be at least 8 characters with uppercase, lowercase, number and special character');
                isValid = false;
            }
            
            // Password confirmation
            const confirmPassword = document.getElementById('password_confirmation').value;
            if (password !== confirmPassword) {
                showError('passwordConfirmationError', 'Passwords do not match');
                isValid = false;
            }
            
            // Terms validation
            if (!document.getElementById('terms').checked) {
                showError('termsError', 'You must agree to the terms and conditions');
                isValid = false;
            }
            
            if (isValid) {
                // Show loading state
                const registerBtn = document.getElementById('registerBtn');
                registerBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i> Creating Account...';
                registerBtn.disabled = true;
                
                // Submit form
                this.submit();
            }
        });
        
        function showError(elementId, message) {
            const element = document.getElementById(elementId);
            element.textContent = message;
            element.style.display = 'block';
            
            // Add error class to corresponding input
            const inputId = elementId.replace('Error', '');
            const input = document.getElementById(inputId);
            if (input) {
                input.classList.add('is-invalid');
            }
        }
        
        function resetErrors() {
            // Reset all error messages
            const errorElements = document.querySelectorAll('.invalid-feedback');
            errorElements.forEach(element => {
                element.textContent = '';
                element.style.display = 'none';
            });
            
            // Remove error classes from inputs
            const inputs = document.querySelectorAll('.form-control, .form-check-input');
            inputs.forEach(input => {
                input.classList.remove('is-invalid');
            });
            
            // Enable button
            const registerBtn = document.getElementById('registerBtn');
            registerBtn.disabled = false;
            registerBtn.innerHTML = '<i class="fas fa-user-plus me-2"></i> CREATE ACCOUNT';
        }
        
        // Real-time validation
        document.querySelectorAll('#registerForm input').forEach(input => {
            input.addEventListener('blur', function() {
                validateField(this);
            });
        });
        
        function validateField(field) {
            const value = field.value.trim();
            const fieldId = field.id;
            
            switch(fieldId) {
                case 'name':
                    if (value.length < 2) {
                        showError('nameError', 'Name must be at least 2 characters long');
                    } else {
                        clearError(fieldId);
                    }
                    break;
                    
                case 'email':
                    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                    if (!emailRegex.test(value)) {
                        showError('emailError', 'Please enter a valid email address');
                    } else {
                        clearError(fieldId);
                    }
                    break;
                    
                case 'password':
                    const passwordRegex = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/;
                    if (!passwordRegex.test(value)) {
                        showError('passwordError', 'Password must be at least 8 characters with uppercase, lowercase, number and special character');
                    } else {
                        clearError(fieldId);
                    }
                    break;
                    
                case 'password_confirmation':
                    const password = document.getElementById('password').value;
                    if (value !== password) {
                        showError('passwordConfirmationError', 'Passwords do not match');
                    } else {
                        clearError(fieldId);
                    }
                    break;
            }
        }
        
        function clearError(fieldId) {
            const errorElement = document.getElementById(fieldId + 'Error');
            if (errorElement) {
                errorElement.textContent = '';
                errorElement.style.display = 'none';
            }
            
            const input = document.getElementById(fieldId);
            if (input) {
                input.classList.remove('is-invalid');
            }
        }
    </script>
</body>
</html>