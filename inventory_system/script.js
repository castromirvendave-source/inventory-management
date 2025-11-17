document.addEventListener('DOMContentLoaded', function() {
    const loginBtn = document.getElementById('loginBtn');
    const registerBtn = document.getElementById('registerBtn');
    const authForm = document.getElementById('authForm');
    const actionInput = document.getElementById('action');
    const submitBtn = document.getElementById('submitBtn');
    const messageDiv = document.getElementById('message');

    // Toggle to login
    loginBtn.addEventListener('click', function() {
        actionInput.value = 'login';
        submitBtn.textContent = 'Login';
        authForm.action = 'login.php';
        loginBtn.classList.add('active');
        registerBtn.classList.remove('active');
        messageDiv.textContent = '';
    });

    // Toggle to register
    registerBtn.addEventListener('click', function() {
        actionInput.value = 'register';
        submitBtn.textContent = 'Register';
        authForm.action = 'register.php';
        registerBtn.classList.add('active');
        loginBtn.classList.remove('active');
        messageDiv.textContent = '';
    });

    // Form validation
    authForm.addEventListener('submit', function(e) {
        const username = document.getElementById('username').value.trim();
        const password = document.getElementById('password').value.trim();
        
        if (username === '' || password === '') {
            e.preventDefault();
            messageDiv.textContent = 'Please fill in all fields.';
            return;
        }
        
        if (password.length < 6) {
            e.preventDefault();
            messageDiv.textContent = 'Password must be at least 6 characters.';
            return;
        }
    });
});