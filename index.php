<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login to your account</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', 'Lucida Sans Unicode', sans-serif;
            color: #333;
            line-height: 1.6;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
            overflow-x: hidden;
            transition: background 0.5s ease;
        }

        /* Background Options */
        .bg-option-1 {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        .bg-option-2 {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        }

        .bg-option-3 {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        }

        .bg-option-4 {
            background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
        }

        .bg-option-5 {
            background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
        }

        .bg-option-6 {
            background: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%);
        }

        .bg-option-7 {
            background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), 
                        url(https://images.unsplash.com/photo-1497366216548-37526070297c?ixlib=rb-1.2.1&auto=format&fit=crop&w=1950&q=80) no-repeat center center fixed;
            background-size: cover;
        }

        .bg-option-8 {
            background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)), 
                        url(https://images.unsplash.com/photo-1511578314322-379afb476865?ixlib=rb-1.2.1&auto=format&fit=crop&w=1950&q=80) no-repeat center center fixed;
            background-size: cover;
        }

        .login-container {
            width: 100%;
            max-width: 420px;
            margin: 0 auto;
            animation: fadeIn 0.8s ease-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .login-card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 16px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.25);
            overflow: hidden;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .login-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
        }

        .tab-container {
            display: flex;
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            border-bottom: 1px solid #e0e0e0;
            position: relative;
        }

        .tab {
            flex: 1;
            padding: 18px 20px;
            text-align: center;
            background: transparent;
            cursor: pointer;
            transition: all 0.3s ease;
            font-weight: 600;
            color: #6c757d;
            border: none;
            border-bottom: 3px solid transparent;
            font-size: 15px;
            outline: none;
            position: relative;
            z-index: 1;
        }

        .tab.active {
            color: #3498db;
        }

        .tab-slider {
            position: absolute;
            bottom: 0;
            height: 3px;
            background: #3498db;
            transition: all 0.3s ease;
            z-index: 0;
        }

        .tab:hover:not(.active) {
            background: rgba(233, 236, 239, 0.7);
            color: #495057;
        }

        .form-container {
            padding: 35px;
        }

        .form-title {
            text-align: center;
            margin-bottom: 30px;
            color: #2c3e50;
            font-size: 24px;
            font-weight: 700;
            position: relative;
            padding-bottom: 15px;
        }

        .form-title::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 60px;
            height: 3px;
            background: linear-gradient(to right, #3498db, #2c3e50);
            border-radius: 3px;
        }

        .form-group {
            margin-bottom: 24px;
            position: relative;
        }

        .form-group label {
            display: block;
            margin-bottom: 10px;
            font-weight: 600;
            color: #495057;
            font-size: 14px;
            transition: color 0.3s ease;
        }

        .form-input {
            width: 100%;
            padding: 14px 16px;
            border: 2px solid #e9ecef;
            border-radius: 8px;
            font-size: 15px;
            transition: all 0.3s ease;
            background: #fff;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
        }

        .form-input:focus {
            border-color: #3498db;
            box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.2);
            outline: none;
            transform: translateY(-2px);
        }

        .btn {
            display: block;
            width: 100%;
            padding: 16px;
            background: linear-gradient(135deg, #3498db 0%, #2980b9 100%);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 15px;
            box-shadow: 0 4px 15px rgba(52, 152, 219, 0.3);
            position: relative;
            overflow: hidden;
        }

        .btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: all 0.6s;
        }

        .btn:hover::before {
            left: 100%;
        }

        .btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 7px 20px rgba(52, 152, 219, 0.4);
        }

        .btn:active {
            transform: translateY(0);
            box-shadow: 0 4px 15px rgba(52, 152, 219, 0.3);
        }

        .form-footer {
            margin-top: 25px;
            text-align: center;
            font-size: 14px;
            color: #6c757d;
        }

        .form-footer a {
            color: #3498db;
            text-decoration: none;
            transition: color 0.3s ease;
            font-weight: 600;
            position: relative;
        }

        .form-footer a::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 0;
            height: 2px;
            background: #3498db;
            transition: width 0.3s ease;
        }

        .form-footer a:hover {
            color: #2980b9;
        }

        .form-footer a:hover::after {
            width: 100%;
        }

        .hidden {
            display: none;
        }

        .demo-credentials {
            background: linear-gradient(135deg, #e7f3ff 0%, #d4e7ff 100%);
            border: 1px solid #b3d9ff;
            border-radius: 10px;
            padding: 16px;
            margin-bottom: 25px;
            font-size: 13px;
            line-height: 1.5;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.05);
            position: relative;
            overflow: hidden;
        }

        .demo-credentials::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 5px;
            height: 100%;
            background: #3498db;
        }

        .demo-credentials h4 {
            margin-bottom: 8px;
            color: #2980b9;
            font-size: 14px;
            display: flex;
            align-items: center;
        }

        .demo-credentials h4::before {
            content: '💡';
            margin-right: 8px;
            font-size: 16px;
        }

        .password-container {
            position: relative;
        }

        .password-toggle {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: #6c757d;
            cursor: pointer;
            font-size: 16px;
            transition: color 0.3s ease;
            padding: 5px;
            border-radius: 50%;
            width: 32px;
            height: 32px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .password-toggle:hover {
            background: rgba(0, 0, 0, 0.05);
            color: #3498db;
        }

        .logo-container {
            text-align: center;
            margin-bottom: 10px;
            padding-top: 20px;
        }

        .logo {
            font-size: 28px;
            font-weight: 700;
            color: #3498db;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            letter-spacing: 1px;
        }

        /* Background selector */
        .bg-selector {
            position: fixed;
            bottom: 20px;
            right: 20px;
            background: rgba(255, 255, 255, 0.9);
            border-radius: 12px;
            padding: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            z-index: 100;
            max-width: 200px;
        }

        .bg-selector h4 {
            margin-bottom: 10px;
            font-size: 14px;
            color: #2c3e50;
        }

        .bg-options {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 8px;
        }

        .bg-option {
            width: 30px;
            height: 30px;
            border-radius: 6px;
            cursor: pointer;
            border: 2px solid transparent;
            transition: all 0.2s ease;
        }

        .bg-option:hover {
            transform: scale(1.1);
        }

        .bg-option.active {
            border-color: #3498db;
            box-shadow: 0 0 0 2px rgba(52, 152, 219, 0.3);
        }

        /* Responsive adjustments */
        @media (max-width: 480px) {
            .login-container {
                max-width: 100%;
            }

            .form-container {
                padding: 25px 20px;
            }

            .tab {
                padding: 16px 15px;
                font-size: 14px;
            }

            .form-title {
                font-size: 22px;
            }

            .bg-selector {
                bottom: 10px;
                right: 10px;
                left: 10px;
                max-width: none;
            }

            .bg-options {
                grid-template-columns: repeat(8, 1fr);
            }
        }
    </style>
</head>

<body class="bg-option-1">
    <div class="login-container">
        <div class="login-card">
            <div class="logo-container">
                <div class="logo">CONFERENCE</div>
            </div>
            
            <div class="tab-container">
                <div class="tab-slider" id="tabSlider"></div>
                <button class="tab active" data-tab="admin">Administrator</button>
                <button class="tab" data-tab="staff">Staff</button>
            </div>
            
            <!-- Admin Login Form -->
            <div class="form-container" id="adminForm">
                <h2 class="form-title">ADMINISTRATOR LOGIN</h2>
                
                <div class="demo-credentials">
                    <h4>Demo Admin Credentials:</h4>
                    <strong>Username:</strong> windscreen<br>
                    <strong>Password:</strong> adeniji
                </div>
                
                <form id="adminLoginForm" name="form1" method="post" action="login.php">
                    <div class="form-group">
                        <label for="adminUsername">Username</label>
                        <input type="text" name="username" id="adminUsername" class="form-input" placeholder="Enter admin username" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="adminPassword">Password</label>
                        <div class="password-container">
                            <input type="password" name="password" id="adminPassword" class="form-input" placeholder="Enter admin password" required>
                            <button type="button" class="password-toggle" id="adminPasswordToggle">
                                👁️
                            </button>
                        </div>
                    </div>
                    
                    <button type="submit" class="btn" name="submit" id="adminLoginBtn">Login</button>
                </form>
            </div>
            
            <!-- Staff Login Form -->
            <div class="form-container hidden" id="staffForm">
                <h2 class="form-title">STAFF LOGIN</h2>
                
                <div class="demo-credentials">
                    <h4>Demo Staff Credentials:</h4>
                    <strong>Staff ID:</strong> 2<br>
                    <strong>Username:</strong> Senami<br>
                    <strong>Password:</strong> 12345678
                </div>
                
                <form id="staffLoginForm" name="form1" method="post" action="stafflog.php">
                    <div class="form-group">
                        <label for="staffId">Staff ID</label>
                        <input type="text" name="staff_id" id="staffId" class="form-input" placeholder="Enter staff ID" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="staffUsername">Username</label>
                        <input type="text" name="username" id="staffUsername" class="form-input" placeholder="Enter username" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="staffPassword">Password</label>
                        <div class="password-container">
                            <input type="password" name="password" id="staffPassword" class="form-input" placeholder="Enter password" required>
                            <button type="button" class="password-toggle" id="staffPasswordToggle">
                                👁️
                            </button>
                        </div>
                    </div>
                    
                    <button type="submit" class="btn" name="submit" id="staffLoginBtn">Login</button>
                </form>
                
                <div class="form-footer">
                    <a href="resetpassword.php">🔄 Forgot your password?</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Background Selector -->
    <div class="bg-selector">
        <h4>Change Background</h4>
        <div class="bg-options">
            <div class="bg-option active" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);" data-bg="1"></div>
            <div class="bg-option" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);" data-bg="2"></div>
            <div class="bg-option" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);" data-bg="3"></div>
            <div class="bg-option" style="background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);" data-bg="4"></div>
            <div class="bg-option" style="background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);" data-bg="5"></div>
            <div class="bg-option" style="background: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%);" data-bg="6"></div>
            <div class="bg-option" style="background: #2c3e50;" data-bg="7"></div>
            <div class="bg-option" style="background: #34495e;" data-bg="8"></div>
        </div>
    </div>

    <script>
        // Toggle between tabs (Admin and Staff)
        const tabs = document.querySelectorAll('.tab');
        const adminForm = document.getElementById('adminForm');
        const staffForm = document.getElementById('staffForm');
        const tabSlider = document.getElementById('tabSlider');

        // Initialize tab slider position
        function updateTabSlider() {
            const activeTab = document.querySelector('.tab.active');
            if (activeTab) {
                const tabWidth = activeTab.offsetWidth;
                const tabLeft = activeTab.offsetLeft;
                tabSlider.style.width = `${tabWidth}px`;
                tabSlider.style.left = `${tabLeft}px`;
            }
        }

        // Set initial position
        window.addEventListener('load', updateTabSlider);
        window.addEventListener('resize', updateTabSlider);

        tabs.forEach(tab => {
            tab.addEventListener('click', () => {
                tabs.forEach(t => t.classList.remove('active'));
                tab.classList.add('active');
                const targetTab = tab.getAttribute('data-tab');
                
                // Update tab slider position
                updateTabSlider();
                
                if (targetTab === 'admin') {
                    adminForm.classList.remove('hidden');
                    staffForm.classList.add('hidden');
                } else {
                    staffForm.classList.remove('hidden');
                    adminForm.classList.add('hidden');
                }
            });
        });

        // Password visibility toggle
        function togglePasswordVisibility(inputId, toggleBtnId) {
            const passwordInput = document.getElementById(inputId);
            const toggleBtn = document.getElementById(toggleBtnId);
            
            toggleBtn.addEventListener('click', () => {
                if (passwordInput.type === "password") {
                    passwordInput.type = "text";
                    toggleBtn.textContent = "🙈";
                } else {
                    passwordInput.type = "password";
                    toggleBtn.textContent = "👁️";
                }
            });
        }

        togglePasswordVisibility('adminPassword', 'adminPasswordToggle');
        togglePasswordVisibility('staffPassword', 'staffPasswordToggle');

        // Background selector functionality
        const bgOptions = document.querySelectorAll('.bg-option');
        
        bgOptions.forEach(option => {
            option.addEventListener('click', () => {
                // Remove active class from all options
                bgOptions.forEach(opt => opt.classList.remove('active'));
                
                // Add active class to clicked option
                option.classList.add('active');
                
                // Change body background
                const bgNumber = option.getAttribute('data-bg');
                document.body.className = `bg-option-${bgNumber}`;
            });
        });
    </script>
</body>
</html>