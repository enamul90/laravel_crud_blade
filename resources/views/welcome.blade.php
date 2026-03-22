<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Welcome to Our Application</title>

        <!-- Fonts: Instrument Sans (as requested in original) -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700&display=swap" rel="stylesheet" />

        <style>
            /* --- CSS Variables & Reset --- */
            :root {
                /* Colors derived from your Tailwind config */
                --bg-color: #FDFDFC;
                --text-main: #1b1b18;
                --text-muted: #706f6c;
                --accent: #f53003;
                --accent-hover: #d12a00;
                --card-bg: rgba(255, 255, 255, 0.7);
                --card-border: rgba(0, 0, 0, 0.05);
                --card-shadow: 0 20px 40px -10px rgba(0,0,0,0.08);
                
                /* Spacing & Transition */
                --radius-lg: 1rem;
                --radius-full: 9999px;
                --ease-elastic: cubic-bezier(0.34, 1.56, 0.64, 1);
                --ease-smooth: cubic-bezier(0.4, 0, 0.2, 1);
            }

            *, *::before, *::after {
                box-sizing: border-box;
                margin: 0;
                padding: 0;
            }

            body {
                font-family: 'Instrument Sans', ui-sans-serif, system-ui, -apple-system, sans-serif;
                background-color: var(--bg-color);
                color: var(--text-main);
                min-height: 100vh;
                overflow-x: hidden;
                display: flex;
                align-items: center;
                justify-content: center;
                position: relative;
                -webkit-font-smoothing: antialiased;
            }

            /* --- Canvas Background (Animation Layer) --- */
            #canvas-bg {
                position: absolute;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                z-index: 0;
                pointer-events: all; /* Allow mouse interaction */
            }

            /* --- Main Content Container --- */
            .container {
                position: relative;
                z-index: 10;
                width: 100%;
                max-width: 480px;
                padding: 20px;
                opacity: 0; /* For entrance animation */
                transform: translateY(20px);
                animation: fadeUp 0.8s var(--ease-smooth) forwards;
                animation-delay: 0.2s;
            }

            /* --- Glassmorphism Card --- */
            .card {
                background: var(--card-bg);
                backdrop-filter: blur(12px);
                -webkit-backdrop-filter: blur(12px);
                border: 1px solid var(--card-border);
                border-radius: 24px;
                padding: 48px 40px;
                box-shadow: var(--card-shadow);
                text-align: center;
                transition: transform 0.3s var(--ease-smooth), box-shadow 0.3s var(--ease-smooth);
            }

            .card:hover {
                transform: translateY(-4px);
                box-shadow: 0 25px 50px -12px rgba(0,0,0,0.12);
            }

            /* --- Typography --- */
            h1 {
                font-size: 2.5rem;
                font-weight: 700;
                letter-spacing: -0.02em;
                line-height: 1.1;
                margin-bottom: 1rem;
                color: var(--text-main);
            }

            p.subtitle {
                color: var(--text-muted);
                font-size: 1.125rem;
                line-height: 1.6;
                margin-bottom: 2.5rem;
            }

            /* --- Action Button (Link) --- */
            .btn-link {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                background-color: var(--text-main); /* Using dark for primary button creates high contrast */
                color: #fff;
                text-decoration: none;
                font-weight: 600;
                font-size: 1rem;
                padding: 16px 32px;
                border-radius: var(--radius-full);
                transition: all 0.3s var(--ease-smooth);
                position: relative;
                overflow: hidden;
                box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            }

            .btn-link:hover {
                background-color: var(--accent);
                transform: scale(1.05);
                box-shadow: 0 10px 15px -3px rgba(245, 48, 3, 0.3);
            }

            .btn-link:active {
                transform: scale(0.98);
            }

            /* Icon inside button */
            .btn-link svg {
                margin-left: 8px;
                width: 20px;
                height: 20px;
                transition: transform 0.3s ease;
            }
            
            .btn-link:hover svg {
                transform: translateX(4px);
            }

            /* --- Footer / Utility --- */
            .footer-note {
                margin-top: 2rem;
                font-size: 0.875rem;
                color: var(--text-muted);
                opacity: 0.6;
            }

            /* --- Keyframes --- */
            @keyframes fadeUp {
                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }

            /* Mobile Adjustments */
            @media (max-width: 640px) {
                h1 { font-size: 2rem; }
                .card { padding: 32px 24px; }
            }
        </style>
    </head>
    <body>

        <!-- Interactive Background -->
        <canvas id="canvas-bg"></canvas>

        <!-- Main Content -->
        <main class="container">
            <div class="card">
                <!-- Icon / Graphic Placeholder -->
                <div style="margin-bottom: 24px; display: inline-block;">
                    <svg width="64" height="64" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <circle cx="12" cy="12" r="12" fill="#FDFDFC"/>
                        <path d="M12 2L14.09 8.26L20.18 8.63L15.54 12.74L16.91 18.77L12 15.27L7.09 18.77L8.46 12.74L3.82 8.63L9.91 8.26L12 2Z" fill="#f53003" fill-opacity="0.1"/>
                        <path d="M12 6L13.5 10.37L18 10.63L14.5 13.5L15.5 18L12 15.5L8.5 18L9.5 13.5L6 10.63L10.5 10.37L12 6Z" fill="#f53003"/>
                    </svg>
                </div>

                <h1>Welcome to Our Application</h1>
                <p class="subtitle">
                    A powerful platform to manage and explore your content. 
                    Get started by viewing your recent posts.
                </p>

                <!-- Logic preserved: href="/posts" -->
                <a href="/posts" class="btn-link">
                    View Posts
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                    </svg>
                </a>

                <div class="footer-note">
                    &copy; {{ config('app.name', 'Laravel') }} &mdash; Engine v1.0
                </div>
            </div>
        </main>

        <script>
            /**
             * 2D Animation Showcase: Interactive Network Particles
             * This script creates a dynamic background where nodes connect
             * based on proximity, simulating a network or data structure.
             */
            const canvas = document.getElementById('canvas-bg');
            const ctx = canvas.getContext('2d');
            
            let width, height;
            let particles = [];
            
            // Configuration
            const particleCount = 60; // Number of nodes
            const connectionDistance = 150; // Distance to draw lines
            const mouseDistance = 200; // Distance for mouse interaction
            const colorNode = 'rgba(27, 27, 24, 0.3)'; // Dark grey
            const colorLine = 'rgba(27, 27, 24, 0.08)'; // Very faint grey
            
            // Mouse State
            const mouse = { x: null, y: null };

            // Resize Handling
            function resize() {
                width = window.innerWidth;
                height = window.innerHeight;
                canvas.width = width;
                canvas.height = height;
                initParticles();
            }

            // Particle Class
            class Particle {
                constructor() {
                    this.x = Math.random() * width;
                    this.y = Math.random() * height;
                    this.vx = (Math.random() - 0.5) * 0.5; // Slow velocity X
                    this.vy = (Math.random() - 0.5) * 0.5; // Slow velocity Y
                    this.size = Math.random() * 2 + 1;
                }

                update() {
                    // Move
                    this.x += this.vx;
                    this.y += this.vy;

                    // Bounce off edges
                    if (this.x < 0 || this.x > width) this.vx *= -1;
                    if (this.y < 0 || this.y > height) this.vy *= -1;

                    // Mouse Interaction (Gentle repulsion)
                    if (mouse.x != null) {
                        let dx = mouse.x - this.x;
                        let dy = mouse.y - this.y;
                        let distance = Math.sqrt(dx * dx + dy * dy);
                        if (distance < mouseDistance) {
                            const forceDirectionX = dx / distance;
                            const forceDirectionY = dy / distance;
                            const force = (mouseDistance - distance) / mouseDistance;
                            const directionX = forceDirectionX * force * 2; // Push strength
                            const directionY = forceDirectionY * force * 2;
                            this.x -= directionX;
                            this.y -= directionY;
                        }
                    }
                }

                draw() {
                    ctx.beginPath();
                    ctx.arc(this.x, this.y, this.size, 0, Math.PI * 2);
                    ctx.fillStyle = colorNode;
                    ctx.fill();
                }
            }

            function initParticles() {
                particles = [];
                for (let i = 0; i < particleCount; i++) {
                    particles.push(new Particle());
                }
            }

            function animate() {
                ctx.clearRect(0, 0, width, height);

                // Update and draw particles
                for (let i = 0; i < particles.length; i++) {
                    particles[i].update();
                    particles[i].draw();

                    // Draw connections
                    for (let j = i; j < particles.length; j++) {
                        let dx = particles[i].x - particles[j].x;
                        let dy = particles[i].y - particles[j].y;
                        let distance = Math.sqrt(dx*dx + dy*dy);

                        if (distance < connectionDistance) {
                            ctx.beginPath();
                            ctx.strokeStyle = colorLine;
                            ctx.lineWidth = 1;
                            ctx.moveTo(particles[i].x, particles[i].y);
                            ctx.lineTo(particles[j].x, particles[j].y);
                            ctx.stroke();
                        }
                    }
                }
                requestAnimationFrame(animate);
            }

            // Event Listeners
            window.addEventListener('resize', resize);
            window.addEventListener('mousemove', (e) => {
                mouse.x = e.x;
                mouse.y = e.y;
            });
            window.addEventListener('mouseout', () => {
                mouse.x = null;
                mouse.y = null;
            });

            // Start
            resize();
            animate();
        </script>
    </body>
</html>
