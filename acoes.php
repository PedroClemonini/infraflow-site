<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ações Realizadas - InfraFlow</title>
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
            <a href="demandante.php" class="text-slate-300 font-medium hover:text-blue-400 transition">Demandante</a>
            <a href="acoes.php" class="text-blue-500 font-semibold hover:text-blue-400 transition">Ações</a>
            <a href="personas.php" class="text-slate-300 font-medium hover:text-blue-400 transition">Equipe</a>
            <a href="contato.php" class="text-slate-300 font-medium hover:text-blue-400 transition">Contato</a>
        </div>
    </nav>

    <!-- ESBOÇO: textos entre [colchetes] são placeholders a completar pela equipe -->

    <header class="text-center pt-16 pb-10 px-6">
        <p class="text-blue-400 font-mono text-sm uppercase tracking-widest mb-3">Extensão na prática</p>
        <h1 class="text-4xl md:text-5xl font-extrabold text-white mb-4">Ações Realizadas</h1>
        <p class="text-slate-400 text-lg max-w-2xl mx-auto">O que já entregamos ao Laboratório Oficinas 4.0 e o que vem a seguir.</p>
    </header>

    <!-- Indicadores (preencher com números reais) -->
    <section class="max-w-5xl mx-auto px-6 pb-14">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <div class="bg-slate-800 p-6 rounded-xl border border-slate-700 text-center">
                <div class="text-3xl font-extrabold text-white">—</div>
                <p class="text-xs text-slate-400 mt-1 uppercase tracking-wide">Reuniões com o demandante</p>
            </div>
            <div class="bg-slate-800 p-6 rounded-xl border border-slate-700 text-center">
                <div class="text-3xl font-extrabold text-white">—</div>
                <p class="text-xs text-slate-400 mt-1 uppercase tracking-wide">VMs provisionadas</p>
            </div>
            <div class="bg-slate-800 p-6 rounded-xl border border-slate-700 text-center">
                <div class="text-3xl font-extrabold text-white">—</div>
                <p class="text-xs text-slate-400 mt-1 uppercase tracking-wide">Estudantes atendidos</p>
            </div>
            <div class="bg-slate-800 p-6 rounded-xl border border-slate-700 text-center">
                <div class="text-3xl font-extrabold text-white">—</div>
                <p class="text-xs text-slate-400 mt-1 uppercase tracking-wide">Tempo para criar uma VM</p>
            </div>
        </div>
    </section>

    <!-- Projeto principal: VM em um clique -->
    <section class="bg-slate-950 border-y border-slate-800 py-16 md:py-20 px-6">
        <div class="max-w-5xl mx-auto">
            <div class="flex flex-wrap items-center gap-3 mb-3">
                <h2 class="text-3xl font-bold text-white">VM em um Clique</h2>
                <span class="text-xs font-semibold px-3 py-1 rounded-full bg-amber-500/15 text-amber-300 border border-amber-500/30">Em desenvolvimento</span>
            </div>
            <p class="text-slate-400 leading-relaxed max-w-3xl mb-10">Aplicação que permite a estudantes sem formação em computação criar máquinas virtuais com um clique, usando a API da InfraFlow. [Completar: tecnologias usadas, estágio atual, link do repositório.]</p>

            <!-- Fluxo da solução -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-3 md:gap-0 items-stretch">
                <div class="bg-slate-800 border border-slate-700 rounded-xl md:rounded-r-none p-5">
                    <p class="text-xs font-mono text-blue-400 mb-1">01</p>
                    <h3 class="font-bold text-white mb-1">Estudante</h3>
                    <p class="text-sm text-slate-400">Escolhe o tipo de máquina de que precisa.</p>
                </div>
                <div class="bg-slate-800 border border-slate-700 md:border-l-0 rounded-xl md:rounded-none p-5">
                    <p class="text-xs font-mono text-blue-400 mb-1">02</p>
                    <h3 class="font-bold text-white mb-1">Interface web</h3>
                    <p class="text-sm text-slate-400">Um clique envia o pedido.</p>
                </div>
                <div class="bg-blue-600/20 border border-blue-500/50 md:border-l-0 rounded-xl md:rounded-none p-5">
                    <p class="text-xs font-mono text-blue-300 mb-1">03</p>
                    <h3 class="font-bold text-white mb-1">API InfraFlow</h3>
                    <p class="text-sm text-slate-300">Automatiza a criação e a configuração.</p>
                </div>
                <div class="bg-slate-800 border border-slate-700 md:border-l-0 rounded-xl md:rounded-l-none p-5">
                    <p class="text-xs font-mono text-blue-400 mb-1">04</p>
                    <h3 class="font-bold text-white mb-1">VM pronta</h3>
                    <p class="text-sm text-slate-400">Acesso liberado na infraestrutura do laboratório.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Linha do tempo -->
    <section class="max-w-4xl mx-auto py-16 md:py-20 px-6">
        <h2 class="text-3xl font-bold text-white mb-10">Linha do tempo</h2>

        <ol class="relative border-l-2 border-slate-700 ml-3 space-y-10">

            <li class="pl-8 relative">
                <span class="absolute -left-[9px] top-1.5 w-4 h-4 rounded-full bg-emerald-500 ring-4 ring-slate-900"></span>
                <div class="flex flex-wrap items-center gap-3 mb-1">
                    <h3 class="text-lg font-bold text-white">Levantamento da demanda</h3>
                    <span class="text-xs font-semibold px-2.5 py-0.5 rounded-full bg-emerald-500/15 text-emerald-300">Concluído</span>
                </div>
                <p class="text-xs font-mono text-slate-500 mb-2">[data]</p>
                <p class="text-slate-400">[Reunião com o Prof. Cristiano Pessoa para entender as necessidades do Oficinas 4.0.]</p>
            </li>

            <li class="pl-8 relative">
                <span class="absolute -left-[9px] top-1.5 w-4 h-4 rounded-full bg-emerald-500 ring-4 ring-slate-900"></span>
                <div class="flex flex-wrap items-center gap-3 mb-1">
                    <h3 class="text-lg font-bold text-white">Site institucional da InfraFlow</h3>
                    <span class="text-xs font-semibold px-2.5 py-0.5 rounded-full bg-emerald-500/15 text-emerald-300">Concluído</span>
                </div>
                <p class="text-xs font-mono text-slate-500 mb-2">[data]</p>
                <p class="text-slate-400">[Descrever.]</p>
            </li>

            <li class="pl-8 relative">
                <span class="absolute -left-[9px] top-1.5 w-4 h-4 rounded-full bg-amber-500 ring-4 ring-slate-900"></span>
                <div class="flex flex-wrap items-center gap-3 mb-1">
                    <h3 class="text-lg font-bold text-white">API de provisionamento de VMs</h3>
                    <span class="text-xs font-semibold px-2.5 py-0.5 rounded-full bg-amber-500/15 text-amber-300">Em andamento</span>
                </div>
                <p class="text-xs font-mono text-slate-500 mb-2">[data]</p>
                <p class="text-slate-400">[Descrever.]</p>
            </li>

            <li class="pl-8 relative">
                <span class="absolute -left-[9px] top-1.5 w-4 h-4 rounded-full bg-slate-600 ring-4 ring-slate-900"></span>
                <div class="flex flex-wrap items-center gap-3 mb-1">
                    <h3 class="text-lg font-bold text-white">[Próxima ação]</h3>
                    <span class="text-xs font-semibold px-2.5 py-0.5 rounded-full bg-slate-600/30 text-slate-300">Planejado</span>
                </div>
                <p class="text-xs font-mono text-slate-500 mb-2">[data]</p>
                <p class="text-slate-400">[Ex.: testes com estudantes do laboratório, oficina de uso da ferramenta.]</p>
            </li>
        </ol>
    </section>

    <!-- Galeria de evidências -->
    <section class="bg-slate-950 border-t border-slate-800 py-16 md:py-20 px-6">
        <div class="max-w-5xl mx-auto">
            <h2 class="text-3xl font-bold text-white mb-3">Registros</h2>
            <p class="text-slate-400 mb-10">Fotos, capturas de tela e documentos das ações.</p>
            <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                <div class="aspect-video rounded-xl border-2 border-dashed border-slate-700 flex items-center justify-center text-slate-600 text-sm">[foto]</div>
                <div class="aspect-video rounded-xl border-2 border-dashed border-slate-700 flex items-center justify-center text-slate-600 text-sm">[foto]</div>
                <div class="aspect-video rounded-xl border-2 border-dashed border-slate-700 flex items-center justify-center text-slate-600 text-sm">[foto]</div>
            </div>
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
