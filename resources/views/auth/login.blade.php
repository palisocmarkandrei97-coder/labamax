<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <title>Login - LaundryMS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet" />
    <style>
        :root{
            --container-max: 100%;
            --panel-padding: clamp(20px, 2.5vw, 80px);
            --panel-gap: clamp(16px, 2vw, 40px);
            --radius: 24px;
            --primary-start: #667eea;
            --primary-end: #764ba2;
        }

        *{box-sizing:border-box;margin:0;padding:0}

        body{
            font-family: 'Inter',sans-serif;
            background: linear-gradient(135deg,var(--primary-start) 0%,var(--primary-end) 100%);
            min-height:100vh;display:flex;align-items:center;justify-content:center;position:relative;overflow-x:hidden;padding:20px;
        }

        body::before{
            content:'';position:absolute;inset:0;background:url('{{ asset("images/admin/adminloginbg.png") }}') center/cover no-repeat;opacity:0.08;z-index:0;
        }

        .login-wrapper{position:relative;z-index:1;width:100%;max-width:var(--container-max);margin:0 auto;padding:clamp(12px,1.5vw,28px)}

        .login-container{
            background:rgba(255,255,255,0.95);backdrop-filter:blur(18px);border-radius:var(--radius);box-shadow:0 25px 50px rgba(0,0,0,0.15);overflow:hidden;display:flex;gap:var(--panel-gap);align-items:stretch;min-height:min(72vh,900px);position:relative;width:100%;
        }

        /* Ensure panels don't become too narrow when zoomed out */
        .left-panel,.right-panel{flex:1;min-width:300px}

        .left-panel{background:linear-gradient(135deg,var(--primary-start) 0%,var(--primary-end) 100%);display:flex;flex-direction:column;align-items:center;justify-content:center;padding:var(--panel-padding);position:relative;overflow:hidden}

        .left-panel::before{content:'';position:absolute;inset:0;background:url('{{ asset("images/staff/staffloginbg.png") }}') center/cover no-repeat;opacity:0.18;z-index:0}

        .left-panel .content{position:relative;z-index:1;text-align:center;color:#fff}

        .left-panel .main-logo{max-width:clamp(120px,10vw,240px);margin-bottom:clamp(16px,2.5vw,36px);filter:drop-shadow(0 10px 20px rgba(0,0,0,0.3));height:auto}

        .left-panel h1{font-size:clamp(1.6rem,3.2vw,3rem);font-weight:700;margin-bottom:12px;text-shadow:0 2px 10px rgba(0,0,0,0.28)}

        .left-panel p{font-size:clamp(0.95rem,1.2vw,1.15rem);opacity:0.95;line-height:1.6;max-width:360px;margin:0 auto}

        .right-panel{flex:1;padding:var(--panel-padding);display:flex;flex-direction:column;justify-content:center;background:#fff}

        .brand-logo{max-width:clamp(120px,12vw,220px);margin:0 auto 28px;display:block;height:auto}

        .form-title{text-align:center;margin-bottom:28px}

        .form-title h2{font-size:clamp(1.25rem,2.2vw,2rem);font-weight:600;color:#2d3748;margin-bottom:6px}

        .form-title p{color:#718096;font-size:clamp(0.9rem,1.2vw,1rem)}

        .form-group{position:relative;margin-bottom:20px}

        .form-group i{position:absolute;left:16px;top:50%;transform:translateY(-50%);color:#a0aec0;font-size:1.1rem;z-index:2}

        .form-control{padding:clamp(12px,1.5vw,18px) clamp(14px,1.8vw,20px) clamp(12px,1.5vw,18px) 55px;border:2px solid #e2e8f0;border-radius:12px;font-size:clamp(0.95rem,1.1vw,1rem);transition:all .22s ease;background:#f8fafc;min-width:0}

        .form-control:focus{border-color:var(--primary-start);box-shadow:0 0 0 3px rgba(102,126,234,0.08);background:#fff}

        .form-control::placeholder{color:#a0aec0}

        .btn-login{width:100%;padding:clamp(12px,1.5vw,18px);background:linear-gradient(135deg,var(--primary-start) 0%,var(--primary-end) 100%);border:none;border-radius:12px;color:#fff;font-size:clamp(1rem,1.2vw,1.1rem);font-weight:600;transition:all .2s ease;margin-top:8px}

        .btn-login:hover{transform:translateY(-2px);box-shadow:0 10px 25px rgba(102,126,234,0.22)}

        .forgot-link{text-align:center;margin-top:14px}

        .forgot-link a{color:var(--primary-start);text-decoration:none;font-weight:500;transition:color .2s}

        .forgot-link a:hover{color:var(--primary-end)}

        .error-message{color:#e53e3e;font-size:0.875rem;margin-top:6px;display:block}

        .welcome-message p{font-size:1rem;line-height:1.6;opacity:0.9}

        
        .welcome-message .locations{font-size:0.875rem;margin-top:8px;font-weight:500;opacity:0.85}

        /* Modal Styles (unchanged logic but responsive) */
        .ft-modal{display:none;position:fixed;z-index:1000;left:0;top:0;width:100%;height:100%;background-color:rgba(0,0,0,0.5);backdrop-filter:blur(5px)}
        .ft-modal-content{background:#fff;margin:5% auto;padding:clamp(18px,2.5vw,40px);border-radius:16px;width:92%;max-width:640px;position:relative;box-shadow:0 25px 50px rgba(0,0,0,0.2)}
        .ft-close{position:absolute;right:16px;top:12px;font-size:28px;font-weight:700;color:#a0aec0;cursor:pointer;border:none;background:none;transition:color .2s}
        .ft-close:hover{color:#e53e3e}
        .ft-modal-content h3{color:#2d3748;margin-bottom:14px;font-size:clamp(1.05rem,1.8vw,1.4rem);font-weight:600}
        .ft-modal-content p{color:#4a5568;line-height:1.6;margin-bottom:12px}
        .ft-fb-link{display:inline-block;background:linear-gradient(135deg,var(--primary-start) 0%,var(--primary-end) 100%);color:#fff;padding:10px 20px;border-radius:8px;text-decoration:none;font-weight:600;transition:transform .2s}
        .ft-fb-link:hover{transform:translateY(-2px);color:#fff}
        
        

        /* Responsive: small screens stack panels */
        @media (max-width:768px){
            .login-container{flex-direction:column;margin:12px;border-radius:16px;min-height:auto}
            .left-panel{padding:40px 28px}
            .right-panel{padding:36px 28px}
            .form-title h2{font-size:1.5rem}
        }

        @media (max-width:480px){
            .login-wrapper{padding:8px}
            .left-panel,.right-panel{padding:24px 16px}
            .form-control{padding:12px 12px 12px 45px}
            .btn-login{padding:12px}
        }

        /* Large viewport adjustments: prevent excessive stretching and improve readability when zoomed out */
        @media (min-width:1400px){
            .login-container{max-width:1200px;margin-inline:auto}
            .left-panel p{max-width:420px}
            .form-title{margin-bottom:40px}
        }

        @media (min-width:1800px){
            /* add subtle max width and center content on ultra-wide screens */
            .login-wrapper{max-width:1600px}
            .login-container{margin-inline:auto}
            .left-panel,.right-panel{padding:clamp(40px,3.5vw,120px)}
        }
    </style>
</head>
<body>
    <div class="login-wrapper">
        <div class="login-container">
            <div class="left-panel">
                <div class="content">
                    <img src="{{ asset('images/labamaxlogo.png') }}" alt="LaundryMS Logo" class="main-logo" />
                    <div class="welcome-message">
             <h1>Welcome Back</h1>
            <p>Hassle and worry free laundry every day  with maximum clean, convenience, and savings.</p>
             <p class="locations">Bacoor Cavite • Tanza Cavite • Gen Tri Cavite • Sta Rosa Laguna • Las Piñas</p>
                </div>
                </div>
            </div>
            
            <div class="right-panel">
                <img src="{{ asset('images/laundrolinklogo.png') }}" alt="LaundroLink Banner" class="brand-logo" />
                
                <div class="form-title">
                    <h2>Sign In</h2>
                    <p>Enter your credentials to access your account</p>
                </div>          
                
                <form method="POST" action="{{ route('login') }}" aria-label="Login form">
                    @csrf
                    <div class="form-group">
                        <i class="bi bi-envelope-fill"></i>
                        <input type="email" name="email" class="form-control" placeholder="Email Address" value="{{ old('email') }}" required aria-label="Email address" />
    @error('email')
                            <span class="error-message">{{ $message }}</span>
    @enderror
</div>

                    <div class="form-group">
                        <i class="bi bi-lock-fill"></i>
    <input type="password" name="password" class="form-control" placeholder="Password" required aria-label="Password" />
    @error('password')
                            <span class="error-message">{{ $message }}</span>
    @enderror
</div>
                    
                    <button type="submit" class="btn btn-login">
                        <i class="bi bi-box-arrow-in-right me-2"></i>Sign In
                    </button>
                    
                    <div class="forgot-link">
                        <a href="#" id="forgotLink" aria-label="Forgot password">Forgot your password?</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

            <!-- Modal -->
            <div id="ftForgotModal" class="ft-modal" aria-hidden="true" role="dialog" aria-labelledby="ftModalTitle">
                <div class="ft-modal-content" role="document">
                    <button id="ftCloseBtn" class="ft-close" aria-label="Close">&times;</button>
                    <h3 id="ftModalTitle">Laundry Staff Account Assistance</h3>
                    <p>If you are certain that you are entering the correct account details but still receive an <strong>"Invalid login credentials"</strong> message, kindly reach out to the Laundry Shop Administrator through our official support channel or Facebook page by clicking the link below.</p>
                    <p>To help us assist you promptly, please include your <strong>full name</strong>, <strong>employee ID or staff number</strong>, and the <strong>branch where you are assigned</strong>. We also request that you provide a brief explanation of your concern and attach a clear photo of your <strong>Staff ID</strong> or any valid proof of employment.</p>
                    <p>We appreciate your cooperation and patience as we work on resolving your request. Thank you for being part of our team.</p>
                    <p><a href="https://www.facebook.com/LabaMaxPh" target="_blank" rel="noopener" class="ft-fb-link">Go to Administrator Facebook Page</a></p>
        </div>
    </div>
    <script>
        (function () {
            const openLink = document.getElementById('forgotLink');
            const modal = document.getElementById('ftForgotModal');
            const closeBtn = document.getElementById('ftCloseBtn');
            function openModal(e) {
                e.preventDefault();
                modal.style.display = 'flex';
                modal.setAttribute('aria-hidden', 'false');
                document.body.style.overflow = 'hidden';
                closeBtn.focus();
            }
            function closeModal() {
                modal.style.display = 'none';
                modal.setAttribute('aria-hidden', 'true');
                document.body.style.overflow = '';
                openLink.focus();
            }
            openLink.addEventListener('click', openModal);
            closeBtn.addEventListener('click', closeModal);
            modal.addEventListener('click', function (evt) {
                if (evt.target === modal) closeModal();
            });
            document.addEventListener('keydown', function (evt) {
                if (evt.key === 'Escape' && modal.style.display === 'flex') closeModal();
            });
        })();
    </script>
</body>
</html>