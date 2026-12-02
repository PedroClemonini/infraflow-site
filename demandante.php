<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Demandante - InfraFlow</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-900 text-slate-300 pt-20 selection:bg-blue-500 selection:text-white">

    <nav class="fixed top-0 w-full bg-slate-900/95 backdrop-blur-sm border-b border-slate-800 z-50 p-4 flex justify-between items-center px-6 md:px-10 transition-all">
        <a href="index.php" class="flex items-center">
            <img src="public/logo.png" alt="Logo InfraFlow" class="h-10 md:h-12 w-auto object-contain">
        </a>
        <button id="menu-btn" class="block md:hidden text-blue-500 focus:outline-none">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"></path>
            </svg>
        </button>
        <div id="menu" class="hidden absolute top-full left-0 w-full bg-slate-900 border-b border-slate-800 flex-col items-center space-y-4 py-6 md:static md:w-auto md:bg-transparent md:border-none md:flex md:flex-row md:space-y-0 md:space-x-6 md:py-0 shadow-xl md:shadow-none">
            <a href="index.php" class="text-slate-300 font-medium hover:text-blue-400 transition">Home</a>
            <a href="quem-somos.php" class="text-slate-300 font-medium hover:text-blue-400 transition">Quem Somos</a>
            <a href="demandante.php" class="text-blue-500 font-semibold hover:text-blue-400 transition">Demandante</a>
            <a href="acoes.php" class="text-slate-300 font-medium hover:text-blue-400 transition">Ações</a>
            <a href="personas.php" class="text-slate-300 font-medium hover:text-blue-400 transition">Equipe</a>
            <a href="contato.php" class="text-slate-300 font-medium hover:text-blue-400 transition">Contato</a>
        </div>
    </nav>

    <!-- Cabeçalho -->
    <header class="text-center pt-16 pb-10 px-6">
        <p class="text-blue-400 font-mono text-sm uppercase tracking-widest mb-3">Parceiro do projeto</p>
        <h1 class="text-4xl md:text-5xl font-extrabold text-white mb-4">Demandante</h1>
        <p class="text-slate-400 text-lg max-w-2xl mx-auto">Quem nos trouxe o problema, e para quem a solução está sendo construída.</p>
    </header>

    <!-- Perfil do professor -->
    <section class="max-w-5xl mx-auto px-6 pb-16">
        <div class="bg-slate-800 rounded-2xl border border-slate-700 shadow-xl p-8 md:p-10 flex flex-col md:flex-row items-center md:items-start gap-8 md:gap-10">
            <img src="public/cristiano-pessoa.jpg" alt="Prof. Cristiano Pessoa" class="w-44 h-44 md:w-52 md:h-52 rounded-2xl object-cover border-2 border-blue-500 p-1 shadow-lg shrink-0">
            <div class="text-center md:text-left">
                <h2 class="text-3xl font-bold text-white mb-1">Prof. Cristiano Pessoa</h2>
                <p class="text-blue-400 font-mono text-sm mb-5">IFSP Campus Guarulhos · Laboratório Oficinas 4.0</p>

                <!-- TODO: completar com dados do Lattes (formação, área de atuação, resumo) -->
                <p class="text-slate-400 leading-relaxed mb-6">
                    Professor do IFSP Campus Guarulhos e integrante do Laboratório Oficinas 4.0.
                    <span class="text-slate-500 italic">[Resumo da trajetória acadêmica e profissional — completar a partir do Lattes.]</span>
                </p>

                <div class="flex flex-wrap justify-center md:justify-start gap-2 mb-6">
                    <!-- TODO: ajustar as áreas conforme o Lattes -->
                    <span class="text-xs font-semibold px-3 py-1 rounded-full bg-blue-500/15 text-blue-300 border border-blue-500/30">Área de atuação 1</span>
                    <span class="text-xs font-semibold px-3 py-1 rounded-full bg-blue-500/15 text-blue-300 border border-blue-500/30">Área de atuação 2</span>
                    <span class="text-xs font-semibold px-3 py-1 rounded-full bg-blue-500/15 text-blue-300 border border-blue-500/30">Área de atuação 3</span>
                </div>

                <a href="https://busca-cv-lattes.cnpq.br/curriculo/8209790640979327" target="_blank" rel="noopener" class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-500 text-white font-semibold px-5 py-2.5 rounded-lg transition">
                    Currículo Lattes
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                </a>
            </div>
        </div>
    </section>

    <!-- O laboratório -->
    <section class="bg-slate-950 border-y border-slate-800 py-16 md:py-20 px-6">
        <div class="max-w-5xl mx-auto grid md:grid-cols-5 gap-10 items-start">
            <div class="md:col-span-2">
                <p class="text-blue-400 font-mono text-sm uppercase tracking-widest mb-3">Instituição demandante</p>
                <h2 class="text-3xl font-bold text-white mb-4">Laboratório Oficinas 4.0</h2>
                <p class="text-slate-400 leading-relaxed mb-6">Criado em 2021 no IFSP Campus Guarulhos, o Oficinas 4.0 aproxima os estudantes dos conceitos da Indústria 4.0 e da Internet das Coisas (IoT) por meio de projetos práticos, definidos pelos professores em parceria com empresas.</p>
                <a href="https://gru.ifsp.edu.br/oficinas-4-0.html" target="_blank" rel="noopener" class="text-blue-400 hover:text-blue-300 font-semibold text-sm">Página oficial do laboratório →</a>
            </div>
            <div class="md:col-span-3 grid sm:grid-cols-2 gap-4">
                <div class="bg-slate-800 p-6 rounded-xl border border-slate-700">
                    <div class="text-3xl font-extrabold text-white mb-1">2021</div>
                    <p class="text-sm text-slate-400">Ano de criação do laboratório</p>
                </div>
                <div class="bg-slate-800 p-6 rounded-xl border border-slate-700">
                    <h3 class="font-bold text-white mb-1">Indústria 4.0 e IoT</h3>
                    <p class="text-sm text-slate-400">Foco temático das atividades e projetos</p>
                </div>
                <div class="bg-slate-800 p-6 rounded-xl border border-slate-700">
                    <h3 class="font-bold text-white mb-1">Projetos com empresas</h3>
                    <p class="text-sm text-slate-400">Desafios reais propostos em parceria com o setor produtivo</p>
                </div>
                <div class="bg-slate-800 p-6 rounded-xl border border-slate-700">
                    <h3 class="font-bold text-white mb-1">Cursos gratuitos</h3>
                    <p class="text-sm text-slate-400">Eletrônica, programação, automação, robótica e impressão 3D</p>
                </div>
            </div>
        </div>
    </section>

    <!-- A demanda -->
    <section class="max-w-5xl mx-auto py-16 md:py-20 px-6">
        <p class="text-blue-400 font-mono text-sm uppercase tracking-widest mb-3 text-center">A demanda</p>
        <h2 class="text-3xl md:text-4xl font-bold text-white mb-12 text-center">Máquinas virtuais em um clique</h2>

        <div class="grid md:grid-cols-3 gap-6">
            <div class="bg-slate-800 p-8 rounded-xl border border-slate-700 border-t-4 border-t-orange-500">
                <h3 class="text-xl font-bold text-white mb-3">O problema</h3>
                <p class="text-slate-400 leading-relaxed">Estudantes do laboratório precisam de máquinas virtuais para seus projetos, mas muitos não têm formação em computação. Criar e configurar uma VM exige conhecimentos de virtualização, redes e sistemas operacionais que fogem da área deles.</p>
            </div>
            <div class="bg-slate-800 p-8 rounded-xl border border-slate-700 border-t-4 border-t-blue-500">
                <h3 class="text-xl font-bold text-white mb-3">A solicitação</h3>
                <p class="text-slate-400 leading-relaxed">O Prof. Cristiano Pessoa, em nome do Oficinas 4.0, solicitou à InfraFlow uma forma simples de qualquer estudante obter o ambiente computacional de que precisa, sem depender de conhecimento técnico.</p>
            </div>
            <div class="bg-slate-800 p-8 rounded-xl border border-slate-700 border-t-4 border-t-emerald-500">
                <h3 class="text-xl font-bold text-white mb-3">Nossa resposta</h3>
                <p class="text-slate-400 leading-relaxed">Uma aplicação apoiada na API da InfraFlow que cria máquinas virtuais com um clique. A complexidade da infraestrutura fica por nossa conta; o estudante só escolhe o que precisa e usa.</p>
            </div>
        </div>

        <div class="text-center mt-12">
            <a href="acoes.php" class="inline-block border border-blue-500 text-blue-400 hover:bg-blue-500 hover:text-white font-semibold px-6 py-3 rounded-lg transition">Ver o andamento nas Ações Realizadas</a>
        </div>
    </section>

    <script>
        const btn = document.getElementById('menu-btn');
        const menu = document.getElementById('menu');
        btn.addEventListener('click', () => {
            menu.classList.toggle('hidden');
            menu.classList.toggle('flex');
        });
    </script>
</body>
</html>
