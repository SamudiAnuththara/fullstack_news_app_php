<?php

session_start();

if (isset($_SESSION['error'])) {
    echo "<div id='flash-msg' style='color: red; font-weight: bold;'>" . $_SESSION['error'] . "</div>";
    unset($_SESSION['error']);
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #000000 0%, #1a1a1a 100%);
            min-height: 100vh;
            overflow: hidden;
        }

        .container {
            display: flex;
            min-height: 100vh;
            position: relative;
        }

        .left-container {
            flex: 1;
            background: linear-gradient(45deg, rgba(255,255,255,0.1) 0%, rgba(255,255,255,0.05) 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }

        .left-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('https://images.pexels.com/photos/4057766/pexels-photo-4057766.jpeg?auto=compress&cs=tinysrgb&dpr=1&w=500') center/cover;
            filter: grayscale(100%) contrast(120%);
            opacity: 0.3;
            z-index: 1;
        }

        .left-container::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, rgba(0,0,0,0.8) 0%, rgba(0,0,0,0.6) 100%);
            z-index: 2;
        }

        .left-container img {
            display: none;
        }

        .brand-text {
            position: relative;
            z-index: 3;
            color: white;
            font-size: 3.5rem;
            font-weight: 800;
            letter-spacing: -2px;
            text-align: center;
            opacity: 0;
            animation: slideInLeft 1s ease-out 0.5s forwards;
        }

        .right-container {
            flex: 1;
            background: white;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
            position: relative;
        }

        .right-container::before {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            width: 100px;
            height: 100px;
            background: linear-gradient(45deg, #000 0%, #333 100%);
            clip-path: polygon(100% 0, 0 0, 100% 100%);
        }

        .signup-form {
            width: 100%;
            max-width: 400px;
            opacity: 0;
            animation: slideInRight 1s ease-out 0.7s forwards;
        }

        .form-header {
            margin-bottom: 3rem;
            text-align: center;
        }

        .form-header h1 {
            font-size: 2.5rem;
            font-weight: 700;
            color: #000;
            margin-bottom: 0.5rem;
            letter-spacing: -1px;
        }

        .form-header p {
            color: #666;
            font-size: 1rem;
            font-weight: 400;
        }

        .signup-form form {
            display: flex;
            flex-direction: column;
            gap: 2rem;
        }

        .signup-form label {
            display: flex;
            flex-direction: column;
            color: #333;
            font-weight: 600;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            gap: 0.5rem;
        }

        .signup-form input {
            width: 100%;
            padding: 1rem 1.5rem;
            border: 2px solid #f0f0f0;
            background: #fafafa;
            border-radius: 12px;
            font-size: 1rem;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            outline: none;
        }

        .signup-form input:focus {
            border-color: #000;
            background: white;
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }

        .signup-form input::placeholder {
            color: #aaa;
            font-style: italic;
        }

        .signup-form button {
            width: 100%;
            padding: 1rem 2rem;
            background: linear-gradient(135deg, #000 0%, #333 100%);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            text-transform: uppercase;
            letter-spacing: 1px;
            position: relative;
            overflow: hidden;
        }

        .signup-form button::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.6s;
        }

        .signup-form button:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.3);
        }

        .signup-form button:hover::before {
            left: 100%;
        }

        .signup-form button:active {
            transform: translateY(-1px);
        }

        .signin-link {
            text-align: center;
            margin-top: 2rem;
            padding-top: 2rem;
            border-top: 1px solid #f0f0f0;
        }

        .signin-link p {
            color: #666;
            font-size: 0.9rem;
        }

        .signin-link a {
            color: #000;
            text-decoration: none;
            font-weight: 600;
            position: relative;
            transition: all 0.3s ease;
        }

        .signin-link a::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 0;
            height: 2px;
            background: #000;
            transition: width 0.3s ease;
        }

        .signin-link a:hover::after {
            width: 100%;
        }

        #flash-msg {
            position: fixed;
            top: 2rem;
            right: 2rem;
            padding: 1rem 2rem;
            border-radius: 12px;
            font-weight: 600;
            z-index: 1000;
            animation: slideInDown 0.5s ease-out;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            backdrop-filter: blur(10px);
            background: rgba(255,255,255,0.95);
        }

        .floating-elements {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: 1;
        }

        .floating-circle {
            position: absolute;
            border: 2px solid rgba(255,255,255,0.1);
            border-radius: 50%;
            animation: float 6s ease-in-out infinite;
        }

        .circle-1 {
            width: 80px;
            height: 80px;
            top: 20%;
            left: 10%;
            animation-delay: 0s;
        }

        .circle-2 {
            width: 120px;
            height: 120px;
            top: 60%;
            right: 15%;
            animation-delay: 2s;
        }

        .circle-3 {
            width: 60px;
            height: 60px;
            bottom: 20%;
            left: 20%;
            animation-delay: 4s;
        }
        button {
                        width: 100%;
            padding: 1rem 2rem;
            background: linear-gradient(135deg, #000 0%, #333 100%);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            text-transform: uppercase;
            letter-spacing: 1px;
            position: relative;
            overflow: hidden;
        }

        @keyframes slideInLeft {
            from {
                opacity: 0;
                transform: translateX(-50px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes slideInRight {
            from {
                opacity: 0;
                transform: translateX(50px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes slideInDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes float {
            0%, 100% {
                transform: translateY(0px) rotate(0deg);
            }
            50% {
                transform: translateY(-20px) rotate(180deg);
            }
        }

        @media (max-width: 768px) {
            .container {
                flex-direction: column;
            }
            
            .left-container {
                min-height: 40vh;
            }
            
            .brand-text {
                font-size: 2.5rem;
            }
            
            .right-container {
                padding: 1.5rem;
            }
            
            .form-header h1 {
                font-size: 2rem;
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="left-container">
            <div class="floating-elements">
                <div class="floating-circle circle-1"></div>
                <div class="floating-circle circle-2"></div>
                <div class="floating-circle circle-3"></div>
            </div>
            <div class="brand-text">
                Join Our<br>Community
            </div>
            <!-- image goes here -->
            <img src="https://images.pexels.com/photos/4057766/pexels-photo-4057766.jpeg?auto=compress&cs=tinysrgb&dpr=1&w=500" alt="signup-image">
        </div>

        <div class="right-container">
            <div class="signup-form">
                <div class="form-header">
                    <h1>Sign Up</h1>
                    <p>Create your account to get started</p>
                </div>

                <form action="../actions/auth/signup.php" method="POST">
                    <label for="username">
                        Username :
                        <input type="text" name="username" placeholder="Samudhi" required>
                    </label>
                    <label for="email">
                        Email :
                        <input type="email" name="email" placeholder="user@gmail.com" required>
                    </label>
                    <label for="password">
                        Password :
                        <input type="password" name="password" placeholder="*********" required>
                    </label>
                    <label for="re-password">
                        Re-Password :
                        <input type="password" name="re-password" placeholder="***********" required>
                    </label>
                    <button type="submit">SignUp</button>
                </form>

                <button style="margin-top: 5px;"><a href="../index.php" style="text-decoration: none; color: white;">View Articles</a></button>

                <div class="signin-link">
                    <p>Already have an account? <a href="signin.php">Sign in</a></p>
                </div>
            </div>
        </div>
    </div>

    <script>
        setTimeout(() => {
            const msg = document.getElementById("flash-msg");
            if (msg) {
                msg.style.transition = "opacity 0.5s ease";
                msg.style.opacity = "0"; 
                setTimeout(() => msg.remove(), 500); 
            }
        }, 2000);

        // Form input animations
        const inputs = document.querySelectorAll('input');
        inputs.forEach(input => {
            input.addEventListener('focus', function() {
                this.parentElement.style.transform = 'scale(1.02)';
            });
            
            input.addEventListener('blur', function() {
                this.parentElement.style.transform = 'scale(1)';
            });
        });

        // Button click effect
        const signUpBtn = document.querySelector('button');
        signUpBtn.addEventListener('click', function(e) {
            let ripple = document.createElement('span');
            let rect = this.getBoundingClientRect();
            let size = Math.max(rect.width, rect.height);
            let x = e.clientX - rect.left - size / 2;
            let y = e.clientY - rect.top - size / 2;
            
            ripple.style.cssText = `
                position: absolute;
                width: ${size}px;
                height: ${size}px;
                left: ${x}px;
                top: ${y}px;
                background: rgba(255,255,255,0.3);
                border-radius: 50%;
                transform: scale(0);
                animation: ripple 0.6s ease-out;
                pointer-events: none;
            `;
            
            this.appendChild(ripple);
            
            setTimeout(() => {
                ripple.remove();
            }, 600);
        });

        // Add ripple animation
        const style = document.createElement('style');
        style.textContent = `
            @keyframes ripple {
                to {
                    transform: scale(2);
                    opacity: 0;
                }
            }
        `;
        document.head.appendChild(style);
    </script>

</body>

</html>