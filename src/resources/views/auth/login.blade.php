<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FIZACORE PRO | Log In or Log Out of Life</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    <style>
        :root {
            --p-brand: #ff3e00; /* Warna Orange Racing biar ngebut */
            --p-dark: #000000;
            --p-surface: #f0f2f5;
            --p-accent: #00ff88;
        }

        body, html {
            margin: 0; padding: 0;
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: #ffffff; color: var(--p-dark);
            min-height: 100vh; overflow-x: hidden;
        }

        .wrapper { display: flex; min-height: 100vh; }

        /* --- LEFT SIDE: THE GRIND --- */
        .side-form {
            flex: 1; display: flex; flex-direction: column;
            padding: 40px; background: #ffffff; position: relative;
        }

        .form-container {
            max-width: 400px; width: 100%; margin: auto;
            animation: bounceIn 1s cubic-bezier(0.68, -0.55, 0.27, 1.55);
        }

        @keyframes bounceIn {
            from { opacity: 0; transform: scale(0.5); }
            to { opacity: 1; transform: scale(1); }
        }

        .brand-header {
            display: flex; align-items: center; gap: 10px; margin-bottom: 40px;
        }
        .logo-square {
            width: 45px; height: 45px; background: var(--p-brand);
            border-radius: 50%; display: flex; align-items: center; justify-content: center;
            color: white; font-size: 1.5rem; transform: rotate(-15deg);
            box-shadow: 5px 5px 0px var(--p-dark);
        }
        .brand-name { font-weight: 800; font-size: 1.5rem; letter-spacing: -1.5px; }

        .welcome-text h1 { font-size: 3rem; font-weight: 900; margin: 0; letter-spacing: -3px; line-height: 0.9; }
        .welcome-text p { color: #64748b; margin: 20px 0 30px 0; font-size: 1.1rem; font-weight: 600; line-height: 1.3;}

        /* Input - Neo Brutalism */
        .field-box { margin-bottom: 20px; }
        .field-box label {
            display: block; font-size: 0.8rem; font-weight: 900;
            margin-bottom: 8px; color: var(--p-dark); text-transform: uppercase;
        }
        .input-ctrl {
            width: 100%; padding: 18px; border: 3px solid var(--p-dark);
            border-radius: 12px; font-size: 1rem; transition: 0.2s;
            background: white; box-sizing: border-box; font-weight: 700;
            box-shadow: 4px 4px 0px var(--p-dark);
        }
        .input-ctrl:focus {
            outline: none; transform: translate(-2px, -2px);
            box-shadow: 8px 8px 0px var(--p-brand);
        }

        .btn-prime {
            width: 100%; padding: 20px; background: var(--p-brand); color: white;
            border: 3px solid var(--p-dark); border-radius: 12px; font-weight: 900; font-size: 1.2rem;
            cursor: pointer; transition: 0.2s; display: flex; align-items: center;
            justify-content: center; gap: 12px; margin-top: 30px;
            box-shadow: 6px 6px 0px var(--p-dark);
        }
        .btn-prime:hover { transform: translate(-2px, -2px); box-shadow: 10px 10px 0px var(--p-dark); }
        .btn-prime:active { transform: translate(2px, 2px); box-shadow: 2px 2px 0px var(--p-dark); }

        /* --- RIGHT SIDE: THE FLEX --- */
        .side-visual {
            flex: 1.2; background: #6366f1; position: relative;
            display: flex; align-items: center; justify-content: center; overflow: hidden;
        }

        .bg-meme {
            position: absolute; font-size: 15rem; opacity: 0.1; font-weight: 900;
            color: white; transform: rotate(-20deg); pointer-events: none;
        }

        .prestige-card {
            position: relative; z-index: 5; background: white;
            border: 4px solid var(--p-dark); padding: 40px; border-radius: 24px;
            width: 80%; max-width: 480px; box-shadow: 20px 20px 0px rgba(0,0,0,0.2);
        }

        .bento-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-top: 30px; }
        .bento-item {
            border: 2px solid var(--p-dark); padding: 15px; border-radius: 15px;
            background: var(--p-surface); transition: 0.3s;
        }
        .bento-item:hover { transform: rotate(3deg) scale(1.05); background: #fef08a; }

        .prestige-card h2 { font-size: 2.5rem; font-weight: 900; line-height: 1; letter-spacing: -2px; }
        
        .floating-sticker {
            position: absolute; background: #fbbf24; border: 2px solid black;
            padding: 5px 15px; font-weight: 900; border-radius: 50px;
            font-size: 0.8rem; top: -15px; left: 20px; transform: rotate(-10deg);
        }

        @media (max-width: 1024px) { .side-visual { display: none; } }
    </style>
</head>
<body x-data="{ showPass: false, loading: false }">

    <div class="wrapper">
        <section class="side-form">
            <div class="brand-header">
                <div class="logo-square"><i class="fa-solid fa-face-grin-tongue-wink"></i></div>
                <div class="brand-name">FIZACORE <span style="color:var(--p-brand)">XP</span></div>
            </div>

            <div class="form-container">
                <div class="welcome-text">
                    <h1>Gass In!</h1>
                    <p>Stop scrolling TikTok, teknisi udah nungguin datanya di-update nih. 🗿</p>
                </div>

                <form action="{{ route('login') }}" method="POST" @submit="loading = true">
                    @csrf
                    <div class="field-box">
                        <label>Email Bosku</label>
                        <input type="email" name="email" class="input-ctrl" placeholder="admin.kece@fizacore.pro" required>
                    </div>

                    <div class="field-box">
                        <label>Password Rahasia</label>
                        <div style="position: relative;">
                            <input :type="showPass ? 'text' : 'password'" name="password" class="input-ctrl" placeholder="jangan '123456' ya" required>
                            <span @click="showPass = !showPass" style="position: absolute; right: 20px; top: 50%; transform: translateY(-50%); cursor: pointer;">
                                <i class="fa-solid" :class="showPass ? 'fa-eye-slash' : 'fa-eye'"></i>
                            </span>
                        </div>
                    </div>

                    <div style="display: flex; justify-content: space-between; font-weight: 800; font-size: 0.8rem; margin-top: -10px;">
                        <label style="cursor: pointer; display: flex; align-items: center; gap: 5px;">
                            <input type="checkbox" name="remember" style="accent-color: var(--p-brand)"> Ingat Aku Selamanya
                        </label>
                        <a href="#" style="color: var(--p-brand); text-decoration: none;">Lupa? Skill Issue.</a>
                    </div>

                    <button type="submit" class="btn-prime">
                        <span x-show="!loading">MASUK SEKARANG! 🚀</span>
                        <span x-show="loading">SABAR LAGI LOADING...</span>
                    </button>
                </form>

                <div style="margin-top: 50px; text-align: center; font-size: 0.75rem; font-weight: 700; color: #94a3b8;">
                    Dibuat dengan ☕ dan Air Mata Admin. <br>
                    &copy; 2026 FIZACORE OVERPOWERED.
                </div>
            </div>
        </section>

        <section class="side-visual">
            <div class="bg-meme">STOKS</div>
            
            <div class="prestige-card">
                <div class="floating-sticker">#1 BEST CRM EVER (PROBABLY)</div>
                <h2>Kelola Job <br> Biar Gak <span style="color: #6366f1; text-decoration: underline;">Overthink</span>.</h2>
                <p>Teknisi senang, owner tenang, cuan datang. Gak perlu pusing rekap manual pake buku tulis warung lagi.</p>
                
                <div class="bento-grid">
                    <div class="bento-item">
                        <div style="font-size: 1.5rem;">🔥</div>
                        <div style="font-weight: 900; font-size: 1.1rem;">Very Fast</div>
                        <div style="font-size: 0.7rem; font-weight: 700; color: #64748b;">Gak pake lemot!</div>
                    </div>
                    <div class="bento-item">
                        <div style="font-size: 1.5rem;">💎</div>
                        <div style="font-weight: 900; font-size: 1.1rem;">Anti-Rungkad</div>
                        <div style="font-size: 0.7rem; font-weight: 700; color: #64748b;">Data aman sentosa.</div>
                    </div>
                    <div class="bento-item" style="grid-column: span 2; display: flex; align-items: center; justify-content: space-between; background: #000; color: white;">
                        <div>
                            <div style="font-weight: 900;">Auto-Cuan Mode</div>
                            <div style="font-size: 0.6rem; opacity: 0.7;">Efficiency increased by 200%</div>
                        </div>
                        <i class="fa-solid fa-money-bill-trend-up" style="color: var(--p-accent); font-size: 1.5rem;"></i>
                    </div>
                </div>
            </div>
        </section>
    </div>

</body>
</html>