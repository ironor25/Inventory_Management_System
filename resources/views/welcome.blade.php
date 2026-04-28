<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>JalShield - Smart Water Automation</title>
    <meta name="description" content="JalShield automatically starts and stops water flow based on tank levels. Modern, intelligent water control system.">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <style>
        :root {
            --bg-gradient-1: #E6F7FF;
            --bg-gradient-2: #B3E5FC;
            --bg-gradient-3: #81D4FA;
            --accent: #0288D1;
            --glow: #00E5FF;
            --base: #F7FCFF;
            --glass: rgba(255, 255, 255, 0.2);
            --glass-border: rgba(255, 255, 255, 0.4);
            --text-main: #014361;
            --text-light: #0277BD;
        }

        body {
            margin: 0;
            font-family: 'Inter', sans-serif;
            background: var(--base);
            color: var(--text-main);
            overflow-x: hidden;
            -webkit-font-smoothing: antialiased;
        }

        .background-wrapper {
            position: fixed;
            top: 0;
            left: 0;
            width: 100vw;
            height: 100vh;
            background: linear-gradient(135deg, var(--bg-gradient-1), var(--bg-gradient-2), var(--bg-gradient-3));
            z-index: -2;
        }

        .bubble {
            position: absolute;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.5);
            filter: blur(60px);
            z-index: -1;
            animation: float 15s infinite ease-in-out;
        }
        .bubble-1 { width: 400px; height: 400px; top: 5%; left: 5%; animation-duration: 20s; }
        .bubble-2 { width: 500px; height: 500px; bottom: 10%; right: 5%; background: rgba(0, 229, 255, 0.2); animation-duration: 25s; animation-delay: -5s; }
        .bubble-3 { width: 300px; height: 300px; top: 40%; left: 50%; animation-duration: 18s; animation-delay: -10s; }

        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1.25rem 5%;
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-bottom: 1px solid var(--glass-border);
            position: fixed;
            width: 100%;
            box-sizing: border-box;
            z-index: 100;
        }

        .logo {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--accent);
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .logo i {
            color: var(--glow);
            font-size: 1.75rem;
        }

        .nav-links {
            display: flex;
            gap: 2.5rem;
        }

        .nav-links a {
            text-decoration: none;
            color: var(--text-main);
            font-weight: 500;
            transition: color 0.3s;
            font-size: 0.95rem;
        }

        .nav-links a:hover {
            color: var(--accent);
        }

        .btn {
            padding: 0.75rem 1.75rem;
            border-radius: 100px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            border: none;
            font-family: inherit;
            font-size: 1rem;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn-primary {
            background: var(--accent);
            color: white;
            box-shadow: 0 8px 20px rgba(2, 136, 209, 0.3);
        }

        .btn-primary:hover {
            background: #0277bd;
            box-shadow: 0 8px 25px rgba(0, 229, 255, 0.5);
            transform: translateY(-2px);
        }

        .btn-glass {
            background: rgba(255, 255, 255, 0.25);
            color: var(--text-main);
            border: 1px solid var(--glass-border);
            backdrop-filter: blur(10px);
        }

        .btn-glass:hover {
            background: rgba(255, 255, 255, 0.4);
            transform: translateY(-2px);
            border-color: rgba(255, 255, 255, 0.6);
        }

        .hero {
            min-height: 100vh;
            display: flex;
            align-items: center;
            padding: 8rem 5% 4rem;
            box-sizing: border-box;
            max-width: 1400px;
            margin: 0 auto;
            gap: 4rem;
            opacity: 0;
            animation: fadeIn 1s forwards ease-out 0.2s;
        }

        @keyframes fadeIn {
            to { opacity: 1; }
        }

        .hero-content {
            flex: 1;
        }

        .badge {
            display: inline-block;
            padding: 0.5rem 1rem;
            background: rgba(255, 255, 255, 0.3);
            border: 1px solid var(--glass-border);
            border-radius: 100px;
            font-size: 0.875rem;
            font-weight: 600;
            color: var(--accent);
            margin-bottom: 1.5rem;
            backdrop-filter: blur(10px);
        }

        .hero-title {
            font-size: clamp(3rem, 4vw, 4.5rem);
            font-weight: 700;
            line-height: 1.1;
            margin-bottom: 1.5rem;
            color: var(--text-main);
            letter-spacing: -0.02em;
        }

        .hero-subtitle {
            font-size: clamp(1.125rem, 1.5vw, 1.25rem);
            line-height: 1.6;
            color: var(--text-light);
            margin-bottom: 2.5rem;
            max-width: 540px;
        }

        .hero-actions {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .hero-visual {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            position: relative;
        }

        .glass-card {
            background: linear-gradient(145deg, rgba(255, 255, 255, 0.4) 0%, rgba(255, 255, 255, 0.1) 100%);
            backdrop-filter: blur(24px);
            -webkit-backdrop-filter: blur(24px);
            border: 1px solid rgba(255, 255, 255, 0.5);
            border-radius: 32px;
            padding: 3rem 2rem;
            width: 100%;
            max-width: 380px;
            box-shadow: 0 30px 60px rgba(0, 0, 0, 0.05), inset 0 0 0 1px rgba(255,255,255,0.2);
            animation: floating 6s infinite ease-in-out;
        }

        @keyframes floating {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-15px); }
        }

        .tank-wrapper {
            position: relative;
            width: 180px;
            height: 280px;
            margin: 0 auto 2.5rem;
        }

        .tank-container {
            width: 100%;
            height: 100%;
            border: 6px solid rgba(255,255,255,0.7);
            border-radius: 20px 20px 30px 30px;
            position: relative;
            overflow: hidden;
            background: rgba(255,255,255,0.2);
            box-shadow: inset 0 0 20px rgba(255,255,255,0.4), 0 10px 30px rgba(0,0,0,0.05);
            z-index: 2;
        }

        /* Measurements markers */
        .tank-markers {
            position: absolute;
            top: 0;
            left: -20px;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 20px 0;
            box-sizing: border-box;
            z-index: 1;
        }
        
        .marker {
            width: 10px;
            height: 2px;
            background: var(--accent);
            opacity: 0.5;
        }

        .water-1, .water-2 {
            position: absolute;
            left: -110px; /* (400 - 180) / 2 */
            width: 400px;
            height: 400px;
            border-radius: 40%;
        }

        .water-1 {
            background: linear-gradient(to top, #0288D1, #00E5FF);
            opacity: 0.85;
            animation: spin 5s infinite linear;
            bottom: -320px; 
        }

        .water-2 {
            background: linear-gradient(to top, #0277BD, #40C4FF);
            opacity: 0.5;
            animation: spin 7s infinite linear;
            bottom: -310px;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .status-container {
            background: rgba(255,255,255,0.5);
            border-radius: 20px;
            padding: 1.25rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border: 1px solid var(--glass-border);
        }

        .status-info {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .status-dot {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: var(--accent);
            box-shadow: 0 0 10px var(--accent);
            transition: all 0.3s ease;
        }

        .status-dot.active {
            background: var(--glow);
            box-shadow: 0 0 12px var(--glow);
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% { box-shadow: 0 0 0 0 rgba(0, 229, 255, 0.6); }
            70% { box-shadow: 0 0 0 10px rgba(0, 229, 255, 0); }
            100% { box-shadow: 0 0 0 0 rgba(0, 229, 255, 0); }
        }

        .status-text {
            font-weight: 700;
            color: var(--text-main);
            font-size: 1.1rem;
            margin: 0;
        }

        .status-label {
            font-size: 0.75rem;
            color: var(--text-light);
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 2px;
        }

        .level-percentage {
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--accent);
            width: 50px;
            text-align: right;
        }

        @media (max-width: 992px) {
            .hero {
                flex-direction: column;
                text-align: center;
                padding-top: 10rem;
                gap: 3rem;
            }
            .hero-subtitle {
                margin: 0 auto 2.5rem;
            }
            .hero-actions {
                justify-content: center;
            }
            .nav-links {
                display: none;
            }
        }
    </style>
</head>
<body>
    <div class="background-wrapper">
        <div class="bubble bubble-1"></div>
        <div class="bubble bubble-2"></div>
        <div class="bubble bubble-3"></div>
    </div>

    <nav class="navbar">
        <div class="logo">
            <i class="ph-fill ph-drop"></i>
            JalShield
        </div>
        <div class="nav-links">
            <a href="#">Home</a>
            <a href="#">Features</a>
            <a href="#">System</a>
            <a href="#">Contact</a>
        </div>
        <a href="{{ route('signup') }}" class="btn btn-primary" >Register<i class="ph ph-arrow-right"></i></a>
    </nav>

    <main class="hero">
        <div class="hero-content">
            <div class="badge">
                <i class="ph-fill ph-sparkle"></i> Next-Gen Automation
            </div>
            <h1 class="hero-title">Water Control.<br>Fully Automated.</h1>
            <p class="hero-subtitle">JalShield automatically starts and stops water flow based on tank levels. No manual effort needed.</p>
            <div class="hero-actions">
                <a href="#" class="btn btn-primary">View Live System</a>
                <a href="#" class="btn btn-glass">Get Started</a>
            </div>
        </div>
        
        <div class="hero-visual">
            <div class="glass-card">
                <div class="tank-wrapper">
                    <div class="tank-markers">
                        <div class="marker"></div>
                        <div class="marker"></div>
                        <div class="marker"></div>
                        <div class="marker"></div>
                        <div class="marker"></div>
                    </div>
                    <div class="tank-container">
                        <div class="water-2" id="water2"></div>
                        <div class="water-1" id="water1"></div>
                    </div>
                </div>
                
                <div class="status-container">
                    <div class="status-info">
                        <div class="status-dot active" id="statusDot"></div>
                        <div>
                            <div class="status-label">System Status</div>
                            <div class="status-text" id="statusText">Motor ON</div>
                        </div>
                    </div>
                    <div class="level-percentage" id="levelText">
                        15%
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script>
        const water1 = document.getElementById('water1');
        const water2 = document.getElementById('water2');
        const levelText = document.getElementById('levelText');
        const statusText = document.getElementById('statusText');
        const statusDot = document.getElementById('statusDot');
        
        let level = 15;
        let filling = true;
        let lastTime = performance.now();
        
        function updateSystem(time) {
            const deltaTime = time - lastTime;
            lastTime = time;
            
            // filling rate: 8% per second. Draining rate: 5% per second
            if (filling) {
                level += (8 * deltaTime) / 1000;
                if (level >= 95) filling = false;
            } else {
                level -= (5 * deltaTime) / 1000;
                if (level <= 15) filling = true;
            }
            
            const bottomPx = -380 + (level / 100) * 260;
            water1.style.bottom = bottomPx + 'px';
            water2.style.bottom = (bottomPx + 15) + 'px';
            
            levelText.textContent = Math.round(level) + '%';
            
            if (filling) {
                statusText.textContent = 'Motor ON';
                statusDot.classList.add('active');
            } else {
                statusText.textContent = 'Motor OFF';
                statusDot.classList.remove('active');
            }
            
            requestAnimationFrame(updateSystem);
        }
        
        requestAnimationFrame((time) => {
            lastTime = time;
            updateSystem(time);
        });
    </script>
</body>
</html>
