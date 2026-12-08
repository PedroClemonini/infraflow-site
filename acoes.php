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

    <!-- Cabeçalho / produto -->
    <header class="max-w-6xl mx-auto px-6 pt-14 pb-16 grid lg:grid-cols-2 gap-12 items-center">
        <div>
            <p class="text-blue-400 font-mono text-sm uppercase tracking-widest mb-3">Ações realizadas</p>
            <h1 class="text-4xl md:text-5xl font-extrabold text-white leading-tight mb-5">Plataforma InfraFlow: <span class="text-blue-500">máquinas virtuais em um clique.</span></h1>
            <p class="text-slate-400 text-lg leading-relaxed mb-8">Desenvolvemos para o Laboratório Oficinas 4.0 uma ferramenta que automatiza a criação de máquinas virtuais no Proxmox. Estudantes sem familiaridade com virtualização escolhem o sistema e o tamanho da máquina, clicam em implantar e recebem uma VM pronta para usar, com acesso pelo próprio navegador.</p>
            <div class="flex flex-wrap gap-3">
                <a href="https://infraflow.laboficinas40.com.br/" target="_blank" rel="noopener" class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-500 text-white font-semibold px-5 py-3 rounded-lg transition">
                    Acessar a plataforma
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                </a>
            </div>
        </div>
        <a href="public/app/maquinas-virtuais.png" target="_blank" class="block rounded-xl overflow-hidden border border-slate-700 shadow-2xl shadow-blue-900/30 hover:border-blue-500 transition">
            <img src="public/app/maquinas-virtuais.png" alt="Painel de máquinas virtuais da plataforma InfraFlow" class="w-full h-auto">
        </a>
    </header>

    <!-- Indicadores -->
    <section class="max-w-6xl mx-auto px-6 pb-16">
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="bg-slate-800 p-6 rounded-xl border border-slate-700 text-center">
                <div class="text-3xl font-extrabold text-white">1 clique</div>
                <p class="text-xs text-slate-400 mt-1 uppercase tracking-wide">para criar uma VM</p>
            </div>
            <div class="bg-slate-800 p-6 rounded-xl border border-slate-700 text-center">
                <div class="text-3xl font-extrabold text-white">2</div>
                <p class="text-xs text-slate-400 mt-1 uppercase tracking-wide">Sistemas: Ubuntu e Debian</p>
            </div>
            <div class="bg-slate-800 p-6 rounded-xl border border-slate-700 text-center">
                <div class="text-3xl font-extrabold text-white">4</div>
                <p class="text-xs text-slate-400 mt-1 uppercase tracking-wide">Microsserviços</p>
            </div>
        </div>
    </section>

    <!-- Antes x depois -->
    <section class="bg-slate-950 border-y border-slate-800 py-16 md:py-20 px-6">
        <div class="max-w-6xl mx-auto">
            <h2 class="text-3xl font-bold text-white mb-3 text-center">O que muda para o estudante</h2>
            <p class="text-slate-400 text-center max-w-2xl mx-auto mb-12">A complexidade do Proxmox continua existindo, mas passa a ser responsabilidade da plataforma.</p>
            <div class="grid md:grid-cols-2 gap-6">
                <div class="bg-slate-800 p-8 rounded-xl border border-slate-700 border-t-4 border-t-orange-500">
                    <h3 class="text-xl font-bold text-white mb-5">Sem a InfraFlow</h3>
                    <ol class="space-y-3 text-slate-400 text-sm list-decimal pl-5 marker:text-orange-400">
                        <li>Pedir acesso ao painel do Proxmox</li>
                        <li>Clonar o template certo do sistema operacional</li>
                        <li>Definir CPU, memória e disco</li>
                        <li>Configurar rede e endereço IP</li>
                        <li>Escrever o cloud-init com usuário e chaves SSH</li>
                        <li>Instalar os pacotes necessários na máquina</li>
                        <li>Descobrir como acessar a VM por SSH</li>
                    </ol>
                </div>
                <div class="bg-slate-800 p-8 rounded-xl border border-slate-700 border-t-4 border-t-emerald-500">
                    <h3 class="text-xl font-bold text-white mb-5">Com a InfraFlow</h3>
                    <ol class="space-y-3 text-slate-400 text-sm list-decimal pl-5 marker:text-emerald-400">
                        <li>Entrar com a conta criada pelo laboratório</li>
                        <li>Dar um nome à aplicação e escolher Ubuntu ou Debian</li>
                        <li>Escolher o tamanho da máquina</li>
                        <li>Clicar em <strong class="text-white">Implantar</strong> e acompanhar o progresso em tempo real</li>
                        <li>Usar a VM pelo terminal no navegador</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <!-- Funcionalidades -->
    <section class="max-w-6xl mx-auto py-16 md:py-20 px-6">
        <h2 class="text-3xl font-bold text-white mb-12 text-center">Funcionalidades</h2>
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
            <div class="bg-slate-800 p-6 rounded-xl border border-slate-700 hover:border-blue-500 transition">
                <div class="bg-blue-500/20 w-11 h-11 rounded-lg flex items-center justify-center text-blue-400 mb-4">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                </div>
                <h3 class="font-bold text-white text-lg mb-2">Implantação em um clique</h3>
                <p class="text-sm text-slate-400">A plataforma gera a configuração Terraform e cria a VM no Proxmox a partir de templates prontos de Ubuntu e Debian.</p>
            </div>
            <div class="bg-slate-800 p-6 rounded-xl border border-slate-700 hover:border-blue-500 transition">
                <div class="bg-blue-500/20 w-11 h-11 rounded-lg flex items-center justify-center text-blue-400 mb-4">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17V7m0 10a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2h2a2 2 0 012 2m0 10a2 2 0 002 2h2a2 2 0 002-2M9 7a2 2 0 012-2h2a2 2 0 012 2m0 10V7m0 10a2 2 0 002 2h2a2 2 0 002-2V7a2 2 0 00-2-2h-2a2 2 0 00-2 2"/></svg>
                </div>
                <h3 class="font-bold text-white text-lg mb-2">Painel de máquinas</h3>
                <p class="text-sm text-slate-400">Status, uso de CPU e memória, disco e tempo ligado de cada VM, atualizados automaticamente, com botão para ligar e desligar.</p>
            </div>
            <div class="bg-slate-800 p-6 rounded-xl border border-slate-700 hover:border-blue-500 transition">
                <div class="bg-blue-500/20 w-11 h-11 rounded-lg flex items-center justify-center text-blue-400 mb-4">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 9l3 3-3 3m5 0h3M5 20h14a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                </div>
                <h3 class="font-bold text-white text-lg mb-2">Terminal no navegador</h3>
                <p class="text-sm text-slate-400">Acesso à VM direto pela página da aplicação, sem instalar cliente SSH nem gerenciar chaves manualmente.</p>
            </div>
            <div class="bg-slate-800 p-6 rounded-xl border border-slate-700 hover:border-blue-500 transition">
                <div class="bg-blue-500/20 w-11 h-11 rounded-lg flex items-center justify-center text-blue-400 mb-4">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                </div>
                <h3 class="font-bold text-white text-lg mb-2">Configuração automática</h3>
                <p class="text-sm text-slate-400">Depois de criada, a VM recebe os recursos escolhidos (pacotes e comandos) via Ansible, com validação para impedir tarefas inseguras.</p>
            </div>
            <div class="bg-slate-800 p-6 rounded-xl border border-slate-700 hover:border-blue-500 transition">
                <div class="bg-blue-500/20 w-11 h-11 rounded-lg flex items-center justify-center text-blue-400 mb-4">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <h3 class="font-bold text-white text-lg mb-2">Acompanhamento em tempo real</h3>
                <p class="text-sm text-slate-400">O progresso e os logs de cada implantação aparecem ao vivo na tela, e o histórico de deploys fica registrado.</p>
            </div>
            <div class="bg-slate-800 p-6 rounded-xl border border-slate-700 hover:border-blue-500 transition">
                <div class="bg-blue-500/20 w-11 h-11 rounded-lg flex items-center justify-center text-blue-400 mb-4">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                </div>
                <h3 class="font-bold text-white text-lg mb-2">Contas e permissões</h3>
                <p class="text-sm text-slate-400">O administrador do laboratório cria as contas. Cada estudante vê e controla apenas as próprias aplicações.</p>
            </div>
        </div>
    </section>

    <!-- Telas -->
    <section class="bg-slate-950 border-y border-slate-800 py-16 md:py-20 px-6">
        <div class="max-w-6xl mx-auto">
            <h2 class="text-3xl font-bold text-white mb-3 text-center">A plataforma em uso</h2>
            <p class="text-slate-400 text-center mb-12">Telas da versão implantada no laboratório. Clique para ampliar.</p>
            <div class="grid md:grid-cols-2 gap-8">
                <figure>
                    <a href="public/app/aplicacoes.png" target="_blank" class="block rounded-xl overflow-hidden border border-slate-700 hover:border-blue-500 transition">
                        <img src="public/app/aplicacoes.png" alt="Lista de aplicações" class="w-full h-auto" loading="lazy">
                    </a>
                    <figcaption class="mt-3 text-sm text-slate-400"><strong class="text-white">Aplicações:</strong> cada aplicação corresponde a uma VM, com status, sistema, IP e data do último deploy.</figcaption>
                </figure>
                <figure>
                    <a href="public/app/maquinas-virtuais.png" target="_blank" class="block rounded-xl overflow-hidden border border-slate-700 hover:border-blue-500 transition">
                        <img src="public/app/maquinas-virtuais.png" alt="Painel de máquinas virtuais" class="w-full h-auto" loading="lazy">
                    </a>
                    <figcaption class="mt-3 text-sm text-slate-400"><strong class="text-white">Máquinas virtuais:</strong> visão das VMs no Proxmox, com consumo de recursos e controle de energia.</figcaption>
                </figure>
                <figure>
                    <a href="public/app/detalhe-aplicacao.png" target="_blank" class="block rounded-xl overflow-hidden border border-slate-700 hover:border-blue-500 transition">
                        <img src="public/app/detalhe-aplicacao.png" alt="Detalhe de uma aplicação" class="w-full h-auto" loading="lazy">
                    </a>
                    <figcaption class="mt-3 text-sm text-slate-400"><strong class="text-white">Detalhe da aplicação:</strong> dados da VM, comando de acesso e ações de reimplantar, configurar e remover.</figcaption>
                </figure>
                <figure>
                    <a href="public/app/terminal.png" target="_blank" class="block rounded-xl overflow-hidden border border-slate-700 hover:border-blue-500 transition">
                        <img src="public/app/terminal.png" alt="Terminal web conectado a uma VM" class="w-full h-auto" loading="lazy">
                    </a>
                    <figcaption class="mt-3 text-sm text-slate-400"><strong class="text-white">Terminal web:</strong> sessão SSH aberta no navegador, conectada à VM Debian recém-criada.</figcaption>
                </figure>
            </div>
        </div>
    </section>

    <!-- Arquitetura -->
    <section class="max-w-6xl mx-auto py-16 md:py-20 px-6">
        <h2 class="text-3xl font-bold text-white mb-3 text-center">Como funciona</h2>
        <p class="text-slate-400 text-center max-w-2xl mx-auto mb-12">Arquitetura em microsserviços, cada um com uma responsabilidade.</p>

        <div class="grid grid-cols-1 md:grid-cols-5 gap-3 items-stretch mb-6">
            <div class="bg-slate-800 border border-slate-700 rounded-xl p-5">
                <p class="text-xs font-mono text-blue-400 mb-1">01 · Interface</p>
                <h3 class="font-bold text-white mb-1">Web</h3>
                <p class="text-sm text-slate-400">React + TypeScript. O estudante pede a VM.</p>
            </div>
            <div class="bg-slate-800 border border-slate-700 rounded-xl p-5">
                <p class="text-xs font-mono text-blue-400 mb-1">02 · Gateway</p>
                <h3 class="font-bold text-white mb-1">Nginx</h3>
                <p class="text-sm text-slate-400">Encaminha cada pedido ao serviço certo.</p>
            </div>
            <div class="bg-blue-600/20 border border-blue-500/50 rounded-xl p-5">
                <p class="text-xs font-mono text-blue-300 mb-1">03 · Provisionamento</p>
                <h3 class="font-bold text-white mb-1">app-service</h3>
                <p class="text-sm text-slate-300">Spring Boot. Gera e executa o Terraform.</p>
            </div>
            <div class="bg-slate-800 border border-slate-700 rounded-xl p-5">
                <p class="text-xs font-mono text-blue-400 mb-1">04 · Virtualização</p>
                <h3 class="font-bold text-white mb-1">Proxmox VE</h3>
                <p class="text-sm text-slate-400">Cria a VM a partir do template com cloud-init.</p>
            </div>
            <div class="bg-slate-800 border border-slate-700 rounded-xl p-5">
                <p class="text-xs font-mono text-blue-400 mb-1">05 · Configuração</p>
                <h3 class="font-bold text-white mb-1">ansible-service</h3>
                <p class="text-sm text-slate-400">Instala e configura os recursos na VM.</p>
            </div>
        </div>
        <div class="grid md:grid-cols-2 gap-3 mb-12">
            <div class="bg-slate-800/60 border border-slate-700 rounded-xl p-5">
                <h3 class="font-bold text-white mb-1">auth-service</h3>
                <p class="text-sm text-slate-400">Login, contas e emissão de tokens JWT.</p>
            </div>
            <div class="bg-slate-800/60 border border-slate-700 rounded-xl p-5">
                <h3 class="font-bold text-white mb-1">terminal-service</h3>
                <p class="text-sm text-slate-400">Abre a sessão SSH da VM no navegador.</p>
            </div>
        </div>

        <div class="flex flex-wrap justify-center gap-2">
            <span class="text-xs font-semibold px-3 py-1 rounded-full bg-slate-800 text-slate-300 border border-slate-700">Java 21</span>
            <span class="text-xs font-semibold px-3 py-1 rounded-full bg-slate-800 text-slate-300 border border-slate-700">Spring Boot</span>
            <span class="text-xs font-semibold px-3 py-1 rounded-full bg-slate-800 text-slate-300 border border-slate-700">React</span>
            <span class="text-xs font-semibold px-3 py-1 rounded-full bg-slate-800 text-slate-300 border border-slate-700">TypeScript</span>
            <span class="text-xs font-semibold px-3 py-1 rounded-full bg-slate-800 text-slate-300 border border-slate-700">Python</span>
            <span class="text-xs font-semibold px-3 py-1 rounded-full bg-slate-800 text-slate-300 border border-slate-700">Terraform</span>
            <span class="text-xs font-semibold px-3 py-1 rounded-full bg-slate-800 text-slate-300 border border-slate-700">Ansible</span>
            <span class="text-xs font-semibold px-3 py-1 rounded-full bg-slate-800 text-slate-300 border border-slate-700">Proxmox VE</span>
            <span class="text-xs font-semibold px-3 py-1 rounded-full bg-slate-800 text-slate-300 border border-slate-700">PostgreSQL</span>
            <span class="text-xs font-semibold px-3 py-1 rounded-full bg-slate-800 text-slate-300 border border-slate-700">Docker</span>
            <span class="text-xs font-semibold px-3 py-1 rounded-full bg-slate-800 text-slate-300 border border-slate-700">Nginx</span>
            <span class="text-xs font-semibold px-3 py-1 rounded-full bg-slate-800 text-slate-300 border border-slate-700">WebSocket</span>
        </div>
    </section>

    <!-- Linha do tempo (ESBOÇO: completar datas e descrições) -->
    <section class="bg-slate-950 border-t border-slate-800 py-16 md:py-20 px-6">
        <div class="max-w-4xl mx-auto">
            <h2 class="text-3xl font-bold text-white mb-10">Linha do tempo</h2>
            <ol class="relative border-l-2 border-slate-700 ml-3 space-y-10">

                <li class="pl-8 relative">
                    <span class="absolute -left-[9px] top-1.5 w-4 h-4 rounded-full bg-emerald-500 ring-4 ring-slate-950"></span>
                    <div class="flex flex-wrap items-center gap-3 mb-2">
                        <h3 class="text-lg font-bold text-white">Levantamento da demanda</h3>
                        <span class="text-xs font-semibold px-2.5 py-0.5 rounded-full bg-emerald-500/15 text-emerald-300">Concluído</span>
                    </div>
                    <p class="text-slate-400">Reunião com o Prof. Cristiano Pessoa para entender a necessidade do Oficinas 4.0: dar VMs a estudantes que não dominam o Proxmox.</p>
                </li>

                <li class="pl-8 relative">
                    <span class="absolute -left-[9px] top-1.5 w-4 h-4 rounded-full bg-emerald-500 ring-4 ring-slate-950"></span>
                    <div class="flex flex-wrap items-center gap-3 mb-2">
                        <h3 class="text-lg font-bold text-white">API de provisionamento</h3>
                        <span class="text-xs font-semibold px-2.5 py-0.5 rounded-full bg-emerald-500/15 text-emerald-300">Concluído</span>
                    </div>
                    <p class="text-slate-400">Serviços de autenticação e de aplicações em Spring Boot, com criação de VMs no Proxmox via Terraform.</p>
                </li>

                <li class="pl-8 relative">
                    <span class="absolute -left-[9px] top-1.5 w-4 h-4 rounded-full bg-emerald-500 ring-4 ring-slate-950"></span>
                    <div class="flex flex-wrap items-center gap-3 mb-2">
                        <h3 class="text-lg font-bold text-white">Interface web, Ansible e terminal no navegador</h3>
                        <span class="text-xs font-semibold px-2.5 py-0.5 rounded-full bg-emerald-500/15 text-emerald-300">Concluído</span>
                    </div>
                    <p class="text-slate-400">Painel em React, configuração automática das VMs com Ansible e acesso SSH pelo navegador.</p>
                </li>

                <li class="pl-8 relative">
                    <span class="absolute -left-[9px] top-1.5 w-4 h-4 rounded-full bg-emerald-500 ring-4 ring-slate-950"></span>
                    <div class="flex flex-wrap items-center gap-3 mb-2">
                        <h3 class="text-lg font-bold text-white">Implantação no laboratório</h3>
                        <span class="text-xs font-semibold px-2.5 py-0.5 rounded-full bg-emerald-500/15 text-emerald-300">Concluído</span>
                    </div>
                    <p class="text-slate-400">Plataforma no ar em infraflow.laboficinas40.com.br, conectada ao Proxmox do Oficinas 4.0.</p>
                </li>

                <li class="pl-8 relative">
                    <span class="absolute -left-[9px] top-1.5 w-4 h-4 rounded-full bg-amber-500 ring-4 ring-slate-950"></span>
                    <div class="flex flex-wrap items-center gap-3 mb-2">
                        <h3 class="text-lg font-bold text-white">Uso pelos estudantes</h3>
                        <span class="text-xs font-semibold px-2.5 py-0.5 rounded-full bg-amber-500/15 text-amber-300">Em fase de testes</span>
                    </div>
                    <p class="text-slate-400">Plataforma em testes no laboratório, validando a criação e o acesso às máquinas antes da liberação para os estudantes.</p>
                </li>
            </ol>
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
