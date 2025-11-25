<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perfil Pessoal Moderno</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @keyframes gradient {
            0%, 100% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
        }
        .animate-gradient {
            background-size: 200% 200%;
            animation: gradient 3s ease infinite;
        }
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }
        .float {
            animation: float 3s ease-in-out infinite;
        }
        .particle {
            position: absolute;
            width: 8px;
            height: 8px;
            background: rgba(168, 85, 247, 0.6);
            border-radius: 50%;
            animation: pulse 2s ease-in-out infinite;
        }
        @keyframes pulse {
            0%, 100% { opacity: 0.3; transform: scale(1); }
            50% { opacity: 1; transform: scale(1.5); }
        }
        .glass {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        .glow {
            box-shadow: 0 0 20px rgba(168, 85, 247, 0.5);
        }
        @keyframes fade-in {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        .fade-in {
            animation: fade-in 1s ease-out forwards;
        }
        .card-animate {
            opacity: 0;
            animation: fade-in 0.7s ease-out forwards;
        }
    </style>
</head>
<body class="bg-gradient-to-br from-slate-900 via-purple-900 to-slate-900 text-white min-h-screen overflow-x-hidden">
    
    <!-- Efeito de luz do mouse -->
    <div id="mouse-glow" class="pointer-events-none fixed inset-0 z-30 transition duration-300"></div>
    
    <!-- Partículas animadas -->
    <div class="absolute inset-0 overflow-hidden" id="particles"></div>

    <div class="relative z-10 container mx-auto px-6 py-12">
        <!-- Header -->
        <div class="text-center mb-16 fade-in" id="header">
            <div class="relative inline-block mb-8">
                <div class="absolute inset-0 bg-gradient-to-r from-purple-600 to-pink-600 rounded-full blur-2xl opacity-50 animate-pulse"></div>
                <div class="relative w-40 h-40 mx-auto bg-gradient-to-br from-purple-500 to-pink-500 rounded-full flex items-center justify-center shadow-2xl ring-4 ring-purple-500/50 hover:scale-110 transition-transform duration-300 float">
                    <svg class="w-20 h-20 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                </div>
                <div class="absolute -top-2 -right-2 bg-green-500 w-8 h-8 rounded-full border-4 border-slate-900 animate-bounce"></div>
            </div>
            
            <h1 class="text-6xl font-bold mb-4 bg-gradient-to-r from-purple-400 via-pink-400 to-cyan-400 bg-clip-text text-transparent animate-gradient" id="nome">
                Seu Nome Aqui
            </h1>
            
            <div class="flex items-center justify-center gap-2 text-xl text-purple-300 mb-6">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                </svg>
                <span id="cargo">Desenvolvedor Full Stack</span>
            </div>

            <!-- Informações de contato -->
            <div class="flex flex-wrap justify-center gap-6 mb-8">
                <div class="flex items-center gap-2 px-4 py-2 glass rounded-full hover:bg-white/20 transition-all duration-300 hover:scale-105 cursor-pointer">
                    <svg class="w-5 h-5 text-pink-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    </svg>
                    <span class="text-sm" id="localizacao">São Paulo, Brasil</span>
                </div>
                <div class="flex items-center gap-2 px-4 py-2 glass rounded-full hover:bg-white/20 transition-all duration-300 hover:scale-105 cursor-pointer">
                    <svg class="w-5 h-5 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                    </svg>
                    <span class="text-sm" id="email">seu.email@exemplo.com</span>
                </div>
            </div>

            <!-- Botões sociais -->
            <div class="flex justify-center gap-4">
                <button class="group px-6 py-3 bg-gradient-to-r from-purple-600 to-pink-600 rounded-full font-semibold hover:shadow-2xl hover:shadow-purple-500/50 transition-all duration-300 hover:scale-110 glow">
                    <svg class="inline-block w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23.957-.266 1.983-.399 3.003-.404 1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576 4.765-1.589 8.199-6.086 8.199-11.386 0-6.627-5.373-12-12-12z"/>
                    </svg>
                    GitHub
                </button>
                <button class="group px-6 py-3 bg-gradient-to-r from-cyan-600 to-blue-600 rounded-full font-semibold hover:shadow-2xl hover:shadow-cyan-500/50 transition-all duration-300 hover:scale-110 glow">
                    <svg class="inline-block w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/>
                    </svg>
                    LinkedIn
                </button>
            </div>
        </div>

        <!-- Cards informativos -->
        <div class="grid md:grid-cols-3 gap-8 max-w-6xl mx-auto" id="cards-container">
            <!-- Card 1: Sobre Mim -->
            <div class="card-animate" style="animation-delay: 0ms">
                <div class="group relative">
                    <div class="absolute inset-0 bg-gradient-to-br from-purple-500 via-pink-500 to-red-500 rounded-3xl blur-xl opacity-0 group-hover:opacity-50 transition-opacity duration-500"></div>
                    
                    <div class="relative glass rounded-3xl p-8 hover:border-purple-500/50 transition-all duration-500 hover:scale-105 cursor-pointer">
                        <div class="inline-flex p-4 bg-gradient-to-br from-purple-500 via-pink-500 to-red-500 rounded-2xl mb-4 group-hover:rotate-12 transition-transform duration-500">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                        </div>
                        
                        <h3 class="text-2xl font-bold mb-4 flex items-center gap-2">
                            Sobre Mim
                            <svg class="w-5 h-5 text-yellow-400 group-hover:animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"></path>
                            </svg>
                        </h3>
                        
                        <p class="text-gray-300 leading-relaxed" id="bio">
                            Apaixonado por criar experiências digitais incríveis e transformar ideias em realidade através do código.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Card 2: Habilidades -->
            <div class="card-animate" style="animation-delay: 200ms">
                <div class="group relative">
                    <div class="absolute inset-0 bg-gradient-to-br from-cyan-500 via-blue-500 to-purple-500 rounded-3xl blur-xl opacity-0 group-hover:opacity-50 transition-opacity duration-500"></div>
                    
                    <div class="relative glass rounded-3xl p-8 hover:border-purple-500/50 transition-all duration-500 hover:scale-105 cursor-pointer">
                        <div class="inline-flex p-4 bg-gradient-to-br from-cyan-500 via-blue-500 to-purple-500 rounded-2xl mb-4 group-hover:rotate-12 transition-transform duration-500">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"></path>
                            </svg>
                        </div>
                        
                        <h3 class="text-2xl font-bold mb-4 flex items-center gap-2">
                            Habilidades
                            <svg class="w-5 h-5 text-yellow-400 group-hover:animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"></path>
                            </svg>
                        </h3>
                        
                        <p class="text-gray-300 leading-relaxed" id="habilidades">
                            React • Node.js • Python • UI/UX Design • TypeScript • PHP
                        </p>
                    </div>
                </div>
            </div>

            <!-- Card 3: Interesses -->
            <div class="card-animate" style="animation-delay: 400ms">
                <div class="group relative">
                    <div class="absolute inset-0 bg-gradient-to-br from-amber-500 via-orange-500 to-red-500 rounded-3xl blur-xl opacity-0 group-hover:opacity-50 transition-opacity duration-500"></div>
                    
                    <div class="relative glass rounded-3xl p-8 hover:border-purple-500/50 transition-all duration-500 hover:scale-105 cursor-pointer">
                        <div class="inline-flex p-4 bg-gradient-to-br from-amber-500 via-orange-500 to-red-500 rounded-2xl mb-4 group-hover:rotate-12 transition-transform duration-500">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v13m0-13V6a2 2 0 112 2h-2zm0 0V5.5A2.5 2.5 0 109.5 8H12zm-7 4h14M5 12a2 2 0 110-4h14a2 2 0 110 4M5 12v7a2 2 0 002 2h10a2 2 0 002-2v-7"></path>
                            </svg>
                        </div>
                        
                        <h3 class="text-2xl font-bold mb-4 flex items-center gap-2">
                            Interesses
                            <svg class="w-5 h-5 text-yellow-400 group-hover:animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"></path>
                            </svg>
                        </h3>
                        
                        <p class="text-gray-300 leading-relaxed" id="interesses">
                            Tecnologia • Design • Café • Inovação • Open Source
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <div class="text-center mt-16 text-gray-400">
            <p class="flex items-center justify-center gap-2">
                Feito com 
                <svg class="w-5 h-5 text-red-500 animate-pulse" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/>
                </svg>
                e muita tecnologia
            </p>
        </div>
    </div>

    <script>
        // Dados do perfil - PERSONALIZE AQUI!
        const profileData = {
            nome: 'Isac de Lima Pereira',
            cargo: 'Desenvolvedor Iniciante',
            localizacao: 'São Paulo, Brasil',
            email: 'Isac.delimap23@gmail.com',
            bio: 'Apaixonado por criar experiências digitais incríveis e transformar ideias em realidade através do código.',
            habilidades: [ 'Python',  'Html', 'CSS'],
            interesses: ['Tecnologia', 'Design', 'Café', 'Inovação', 'Open Source']
        };

        // Atualizar conteúdo com os dados
        document.getElementById('nome').textContent = profileData.nome;
        document.getElementById('cargo').textContent = profileData.cargo;
        document.getElementById('localizacao').textContent = profileData.localizacao;
        document.getElementById('email').textContent = profileData.email;
        document.getElementById('bio').textContent = profileData.bio;
        document.getElementById('habilidades').textContent = profileData.habilidades.join(' • ');
        document.getElementById('interesses').textContent = profileData.interesses.join(' • ');

        // Criar partículas
        const particlesContainer = document.getElementById('particles');
        for(let i = 0; i < 20; i++) {
            const particle = document.createElement('div');
            particle.className = 'particle';
            particle.style.left = Math.random() * 100 + '%';
            particle.style.top = Math.random() * 100 + '%';
            particle.style.animationDelay = Math.random() * 3 + 's';
            particle.style.animationDuration = (2 + Math.random() * 3) + 's';
            particlesContainer.appendChild(particle);
        }

        // Efeito de luz seguindo o mouse
        document.addEventListener('mousemove', (e) => {
            const glow = document.getElementById('mouse-glow');
            glow.style.background = `radial-gradient(600px at ${e.clientX}px ${e.clientY}px, rgba(147, 51, 234, 0.15), transparent 80%)`;
        });
    </script>
</body>
</html>