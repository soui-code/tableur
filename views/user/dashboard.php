<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>FlowJob · Dashboard Candidatures</title>
    
    <!-- Google Fonts + Tailwind CSS CDN -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700;14..32,800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Font Awesome 6 (gratuit) pour icônes modernes -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <style>
        * {
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
        }
        
        /* Transitions et animations personnalisées */
        .transition-smooth {
            transition: all 0.2s cubic-bezier(0.2, 0, 0, 1);
        }
        
        .card-hover {
            transition: transform 0.2s ease, box-shadow 0.3s ease;
        }
        
        .card-hover:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 24px -12px rgba(0, 0, 0, 0.12);
        }
        
        /* Sidebar mobile collapse */
        .sidebar-mobile {
            transform: translateX(-100%);
            transition: transform 0.3s ease;
            position: fixed;
            z-index: 50;
        }
        
        .sidebar-mobile.open {
            transform: translateX(0);
        }
        
        /* Scroll horizontal pour KPI sur mobile */
        .kpi-scroll {
            scrollbar-width: thin;
            -webkit-overflow-scrolling: touch;
        }
        
        /* Status badges modernes */
        .status-badge {
            transition: all 0.2s ease;
        }
        
        /* Kanban cards hover */
        .kanban-card {
            transition: all 0.2s ease;
        }
        
        .kanban-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
        }
        
        /* Custom scrollbar */
        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }
        
        ::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }
        
        ::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 10px;
        }
        
        /* Mobile menu overlay */
        .overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0,0,0,0.3);
            z-index: 40;
        }
        
        .overlay.active {
            display: block;
        }
        
        /* Animation fade in */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .animate-fade-in {
            animation: fadeInUp 0.4s ease-out forwards;
        }
    </style>
</head>
<body class="bg-gray-50">

    <!-- Overlay pour mobile sidebar -->
    <div id="mobileOverlay" class="overlay" onclick="closeSidebar()"></div>

    <div class="flex min-h-screen">
        
        <!-- ==================== SIDEBAR MODERNE ==================== -->
        <aside id="sidebar" class="sidebar-mobile lg:relative lg:translate-x-0 fixed inset-y-0 left-0 w-72 bg-white border-r border-gray-100 shadow-sm z-50 flex flex-col transition-smooth">
            <!-- Logo / Brand -->
            <div class="px-6 py-6 border-b border-gray-100">
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 bg-gradient-to-br from-blue-600 to-indigo-600 rounded-xl flex items-center justify-center shadow-sm">
                        <i class="fas fa-briefcase text-white text-sm"></i>
                    </div>
                    <span class="font-bold text-xl tracking-tight bg-gradient-to-r from-gray-800 to-gray-600 bg-clip-text text-transparent">FlowJob</span>
                </div>
                <p class="text-xs text-gray-400 mt-2">Suivi de carrière</p>
            </div>
            
            <!-- Navigation principale -->
            <nav class="flex-1 px-4 py-6 space-y-1">
                <a href="#" class="flex items-center gap-3 px-4 py-2.5 text-gray-700 bg-blue-50 rounded-xl text-sm font-medium transition-smooth">
                    <i class="fas fa-tachometer-alt w-5 h-5 text-blue-600"></i>
                    <span>Dashboard</span>
                </a>
                <a href="#" class="flex items-center gap-3 px-4 py-2.5 text-gray-500 hover:bg-gray-50 rounded-xl text-sm font-medium transition-smooth">
                    <i class="fas fa-paper-plane w-5 h-5"></i>
                    <span>Candidatures</span>
                </a>
                <a href="#" class="flex items-center gap-3 px-4 py-2.5 text-gray-500 hover:bg-gray-50 rounded-xl text-sm font-medium transition-smooth">
                    <i class="fas fa-calendar-alt w-5 h-5"></i>
                    <span>Calendrier</span>
                    <span class="ml-auto text-xs bg-gray-100 px-2 py-0.5 rounded-full">3</span>
                </a>
                <a href="#" class="flex items-center gap-3 px-4 py-2.5 text-gray-500 hover:bg-gray-50 rounded-xl text-sm font-medium transition-smooth">
                    <i class="fas fa-chart-line w-5 h-5"></i>
                    <span>Statistiques</span>
                </a>
                <a href="#" class="flex items-center gap-3 px-4 py-2.5 text-gray-500 hover:bg-gray-50 rounded-xl text-sm font-medium transition-smooth">
                    <i class="fas fa-sliders-h w-5 h-5"></i>
                    <span>Paramètres</span>
                </a>
            </nav>
            
            <!-- Sidebar footer / profil simplifié -->
            <div class="p-4 border-t border-gray-100 mt-auto">
                <div class="flex items-center gap-3 px-2 py-2 rounded-xl bg-gray-50">
                    <div class="w-9 h-9 bg-gradient-to-br from-blue-500 to-indigo-500 rounded-full flex items-center justify-center text-white font-semibold text-sm">
                        <?php echo strtoupper(substr($user['nom'] ?? 'U', 0, 2)); ?>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm font-semibold text-gray-800"><?php echo htmlspecialchars($user['nom'] ?? 'Utilisateur'); ?></p>
                        <p class="text-xs text-gray-500"><?php echo htmlspecialchars($user['domaine'] ?? 'Recherche emploi'); ?></p>
                    </div>
                    <i class="fas fa-chevron-down text-gray-400 text-xs"></i>
                </div>
            </div>
        </aside>

        <!-- ==================== MAIN CONTENT ==================== -->
        <main class="flex-1 lg:ml-0 w-full">
            
            <!-- HEADER avec recherche, notifs, actions -->
            <header class="bg-white/80 backdrop-blur-sm sticky top-0 z-30 border-b border-gray-100 px-4 sm:px-6 py-4">
                <div class="flex items-center justify-between gap-4">
                    <!-- Menu mobile toggle -->
                    <button id="menuToggle" class="lg:hidden text-gray-600 hover:text-gray-900 transition-smooth">
                        <i class="fas fa-bars text-xl"></i>
                    </button>
                    
                    <!-- Titre page mobile/desktop -->
                    <h1 class="text-xl font-semibold text-gray-800 lg:hidden">Dashboard</h1>
                    
                    <!-- Recherche globale -->
                    <div class="hidden md:flex items-center bg-gray-50 rounded-full px-4 py-2 w-80 border border-gray-100 focus-within:border-blue-300 focus-within:bg-white transition-smooth">
                        <i class="fas fa-search text-gray-400 text-sm mr-2"></i>
                        <input type="text" id="searchInput" placeholder="Rechercher une candidature..." class="bg-transparent text-sm flex-1 outline-none text-gray-700">
                    </div>
                    
                    <div class="flex items-center gap-3">
                        <!-- Notifications -->
                        <button class="relative text-gray-500 hover:text-gray-700 transition-smooth">
                            <i class="far fa-bell text-xl"></i>
                            <span class="absolute -top-1 -right-1 w-4 h-4 bg-red-500 text-white text-[10px] rounded-full flex items-center justify-center">3</span>
                        </button>
                        
                        <!-- Ajout rapide candidature -->
                        <a href="<?= BASE_URL ?>//offre/create" class="bg-gradient-to-r from-blue-600 to-indigo-600 text-white px-4 py-2 rounded-xl text-sm font-medium hover:shadow-md transition-smooth flex items-center gap-2">
                            <i class="fas fa-plus text-xs"></i>
                            <span class="hidden sm:inline">Ajouter</span>
                        </a>
                        
                        <!-- Avatar desktop -->
                        <div class="hidden md:flex items-center gap-2 ml-2">
                            <div class="w-8 h-8 bg-gradient-to-br from-blue-500 to-indigo-500 rounded-full flex items-center justify-center text-white text-xs font-semibold">
                                <?php echo strtoupper(substr($user['nom'] ?? 'U', 0, 2)); ?>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Search bar mobile -->
                <div class="md:hidden mt-3">
                    <div class="flex items-center bg-gray-50 rounded-full px-4 py-2 border border-gray-100">
                        <i class="fas fa-search text-gray-400 text-sm mr-2"></i>
                        <input type="text" id="searchInputMobile" placeholder="Rechercher..." class="bg-transparent text-sm flex-1 outline-none">
                    </div>
                </div>
            </header>

            <!-- Contenu principal -->
            <div class="p-4 sm:p-6 space-y-6">
                
                <!-- ==================== KPI CARTES STATISTIQUES ==================== -->
                <div class="kpi-scroll overflow-x-auto pb-2">
                    <div class="flex gap-4 min-w-max lg:min-w-0 lg:grid lg:grid-cols-6 lg:gap-4">
                        <!-- Total candidatures -->
                        <div class="bg-white rounded-2xl p-4 w-44 lg:w-auto shadow-sm border border-gray-100 card-hover">
                            <div class="flex items-center justify-between mb-2">
                                <div class="w-10 h-10 bg-blue-50 rounded-xl flex items-center justify-center">
                                    <i class="fas fa-briefcase text-blue-600 text-lg"></i>
                                </div>
                                <span class="text-2xl font-bold text-gray-800"><?php echo count($offres ?? []); ?></span>
                            </div>
                            <p class="text-sm text-gray-500 font-medium">Total candidatures</p>
                        </div>
                        
                        <!-- En attente -->
                        <?php 
                            $enAttente = count(array_filter($offres ?? [], fn($o) => $o['statut'] === 'En attente' || $o['statut'] === 'envoyée'));
                            $entretiens = count(array_filter($offres ?? [], fn($o) => stripos($o['statut'], 'entretien') !== false));
                            $refus = count(array_filter($offres ?? [], fn($o) => $o['statut'] === 'Refusée' || $o['statut'] === 'refus'));
                            $acceptees = count(array_filter($offres ?? [], fn($o) => $o['statut'] === 'Acceptée' || $o['statut'] === 'accepté'));
                            $tauxReponse = count($offres ?? []) > 0 ? round((($entretiens + $acceptees + $refus) / count($offres)) * 100) : 0;
                        ?>
                        <div class="bg-white rounded-2xl p-4 w-44 lg:w-auto shadow-sm border border-gray-100 card-hover">
                            <div class="flex items-center justify-between mb-2">
                                <div class="w-10 h-10 bg-amber-50 rounded-xl flex items-center justify-center">
                                    <i class="fas fa-clock text-amber-600 text-lg"></i>
                                </div>
                                <span class="text-2xl font-bold text-gray-800"><?php echo $enAttente; ?></span>
                            </div>
                            <p class="text-sm text-gray-500 font-medium">En attente</p>
                        </div>
                        
                        <!-- Entretiens -->
                        <div class="bg-white rounded-2xl p-4 w-44 lg:w-auto shadow-sm border border-gray-100 card-hover">
                            <div class="flex items-center justify-between mb-2">
                                <div class="w-10 h-10 bg-purple-50 rounded-xl flex items-center justify-center">
                                    <i class="fas fa-calendar-check text-purple-600 text-lg"></i>
                                </div>
                                <span class="text-2xl font-bold text-gray-800"><?php echo $entretiens; ?></span>
                            </div>
                            <p class="text-sm text-gray-500 font-medium">Entretiens</p>
                        </div>
                        
                        <!-- Refus -->
                        <div class="bg-white rounded-2xl p-4 w-44 lg:w-auto shadow-sm border border-gray-100 card-hover">
                            <div class="flex items-center justify-between mb-2">
                                <div class="w-10 h-10 bg-rose-50 rounded-xl flex items-center justify-center">
                                    <i class="fas fa-times-circle text-rose-500 text-lg"></i>
                                </div>
                                <span class="text-2xl font-bold text-gray-800"><?php echo $refus; ?></span>
                            </div>
                            <p class="text-sm text-gray-500 font-medium">Refus</p>
                        </div>
                        
                        <!-- Acceptées -->
                        <div class="bg-white rounded-2xl p-4 w-44 lg:w-auto shadow-sm border border-gray-100 card-hover">
                            <div class="flex items-center justify-between mb-2">
                                <div class="w-10 h-10 bg-emerald-50 rounded-xl flex items-center justify-center">
                                    <i class="fas fa-check-circle text-emerald-600 text-lg"></i>
                                </div>
                                <span class="text-2xl font-bold text-gray-800"><?php echo $acceptees; ?></span>
                            </div>
                            <p class="text-sm text-gray-500 font-medium">Acceptées</p>
                        </div>
                        
                        <!-- Taux de réponse -->
                        <div class="bg-white rounded-2xl p-4 w-44 lg:w-auto shadow-sm border border-gray-100 card-hover">
                            <div class="flex items-center justify-between mb-2">
                                <div class="w-10 h-10 bg-indigo-50 rounded-xl flex items-center justify-center">
                                    <i class="fas fa-chart-simple text-indigo-600 text-lg"></i>
                                </div>
                                <span class="text-2xl font-bold text-gray-800"><?php echo $tauxReponse; ?>%</span>
                            </div>
                            <p class="text-sm text-gray-500 font-medium">Taux de réponse</p>
                        </div>
                    </div>
                </div>

                <!-- ==================== VUE KANBAN MODERNE (principal) ==================== -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
                    <div class="flex justify-between items-center mb-5 flex-wrap gap-3">
                        <h2 class="text-lg font-semibold text-gray-800 flex items-center gap-2">
                            <i class="fas fa-columns text-blue-600"></i> Suivi visuel (Kanban)
                        </h2>
                        <div class="flex gap-2">
                            <button id="kanbanViewBtn" class="px-3 py-1.5 text-sm rounded-lg bg-blue-600 text-white transition-smooth">
                                <i class="fas fa-table-columns mr-1"></i> Kanban
                            </button>
                            <button id="tableViewBtn" class="px-3 py-1.5 text-sm rounded-lg bg-gray-100 text-gray-600 hover:bg-gray-200 transition-smooth">
                                <i class="fas fa-table-list mr-1"></i> Tableau
                            </button>
                        </div>
                    </div>
                    
                    <!-- Vue Kanban (par défaut) -->
                    <div id="kanbanView">
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4 overflow-x-auto pb-2">
                            <?php 
                            $colonnes = ['Envoyée', 'Entretien', 'Test technique', 'Acceptée', 'Refusée'];
                            $couleursStatut = [
                                'Envoyée' => 'blue',
                                'Entretien' => 'purple',
                                'Test technique' => 'orange',
                                'Acceptée' => 'emerald',
                                'Refusée' => 'rose'
                            ];
                            foreach($colonnes as $colonne): 
                                $offresColonne = array_filter($offres ?? [], fn($o) => $o['statut'] === $colonne);
                            ?>
                            <div class="bg-gray-50 rounded-xl p-3 min-w-[260px]">
                                <div class="flex justify-between items-center mb-3 px-1">
                                    <h3 class="font-semibold text-gray-700 text-sm"><?php echo $colonne; ?></h3>
                                    <span class="bg-white px-2 py-0.5 rounded-full text-xs text-gray-500"><?php echo count($offresColonne); ?></span>
                                </div>
                                <div class="space-y-2 max-h-[500px] overflow-y-auto pr-1">
                                    <?php foreach($offresColonne as $offre): ?>
                                    <div class="bg-white rounded-xl p-3 shadow-sm border border-gray-100 kanban-card">
                                        <div class="flex justify-between items-start mb-2">
                                            <h4 class="font-semibold text-gray-800 text-sm"><?php echo htmlspecialchars($offre['nom_etps'] ?? ''); ?></h4>
                                            <div class="w-6 h-6 rounded-full bg-gray-100 flex items-center justify-center cursor-pointer hover:bg-gray-200">
                                                <i class="fas fa-ellipsis-h text-gray-500 text-xs"></i>
                                            </div>
                                        </div>
                                        <p class="text-xs text-gray-500 mb-2"><?php echo htmlspecialchars($offre['poste'] ?? ''); ?></p>
                                        <div class="flex justify-between items-center mt-2">
                                            <span class="text-xs text-gray-400"><i class="far fa-calendar-alt mr-1"></i><?php echo date('d/m/Y', strtotime($offre['date'] ?? 'now')); ?></span>
                                            <div class="flex gap-1">
                                                <a href="<?= BASE_URL ?>//offre/edit/<?php echo $offre['id_offre']; ?>" class="text-gray-400 hover:text-blue-600 transition">
                                                    <i class="fas fa-edit text-xs"></i>
                                                </a>
                                                <a href="<?= BASE_URL ?>//offre/delete/<?php echo $offre['id_offre']; ?>" onclick="return confirm('Supprimer cette candidature ?')" class="text-gray-400 hover:text-red-600 transition">
                                                    <i class="fas fa-trash-alt text-xs"></i>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                    <?php endforeach; ?>
                                    <?php if(count($offresColonne) === 0): ?>
                                    <div class="bg-white rounded-xl p-4 text-center border border-dashed border-gray-200">
                                        <i class="fas fa-inbox text-gray-300 text-lg mb-1"></i>
                                        <p class="text-xs text-gray-400">Aucune candidature</p>
                                    </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    
                    <!-- Vue Tableau (alternatif, style moderne sans Excel) -->
                    <div id="tableView" style="display: none;">
                        <div class="overflow-x-auto">
                            <table class="w-full text-sm">
                                <thead>
                                    <tr class="border-b border-gray-200">
                                        <th class="text-left py-3 px-2 font-semibold text-gray-600">Entreprise</th>
                                        <th class="text-left py-3 px-2 font-semibold text-gray-600">Poste</th>
                                        <th class="text-left py-3 px-2 font-semibold text-gray-600">Date</th>
                                        <th class="text-left py-3 px-2 font-semibold text-gray-600">Statut</th>
                                        <th class="text-left py-3 px-2 font-semibold text-gray-600">Actions</th>
                                    </tr>
                                </thead>
                                <tbody id="tableBody">
                                    <?php foreach($offres ?? [] as $offre): ?>
                                    <tr class="border-b border-gray-100 hover:bg-gray-50 transition">
                                        <td class="py-3 px-2 font-medium text-gray-800"><?php echo htmlspecialchars($offre['nom_etps']); ?></td>
                                        <td class="py-3 px-2 text-gray-600"><?php echo htmlspecialchars($offre['poste']); ?></td>
                                        <td class="py-3 px-2 text-gray-500"><?php echo date('d/m/Y', strtotime($offre['date'])); ?></td>
                                        <td class="py-3 px-2">
                                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-700"><?php echo htmlspecialchars($offre['statut']); ?></span>
                                        </td>
                                        <td class="py-3 px-2">
                                            <a href="<?= BASE_URL ?>//offre/edit/<?php echo $offre['id_offre']; ?>" class="text-blue-600 hover:text-blue-800 mr-3"><i class="fas fa-edit"></i></a>
                                            <a href="<?= BASE_URL ?>//offre/delete/<?php echo $offre['id_offre']; ?>" onclick="return confirm('Supprimer ?')" class="text-red-500 hover:text-red-700"><i class="fas fa-trash-alt"></i></a>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- ==================== TIMELINE ACTIVITE RECENTE ==================== -->
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    <!-- Timeline récente -->
                    <div class="lg:col-span-2 bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
                        <h3 class="font-semibold text-gray-800 mb-4 flex items-center gap-2">
                            <i class="fas fa-history text-blue-600"></i> Activité récente
                        </h3>
                        <div class="space-y-4">
                            <?php 
                            $recentes = array_slice($offres ?? [], 0, 5);
                            foreach($recentes as $offre): ?>
                            <div class="flex items-start gap-3 pb-3 border-b border-gray-100 last:border-0">
                                <div class="w-8 h-8 rounded-full bg-gray-100 flex items-center justify-center">
                                    <i class="fas fa-building text-gray-500 text-sm"></i>
                                </div>
                                <div class="flex-1">
                                    <p class="text-sm font-medium text-gray-800">Candidature chez <span class="font-semibold"><?php echo htmlspecialchars($offre['nom_etps']); ?></span></p>
                                    <p class="text-xs text-gray-500">Poste : <?php echo htmlspecialchars($offre['poste']); ?> · Statut : <?php echo htmlspecialchars($offre['statut']); ?></p>
                                    <p class="text-xs text-gray-400 mt-1"><i class="far fa-calendar-alt mr-1"></i><?php echo date('d/m/Y', strtotime($offre['date'])); ?></p>
                                </div>
                            </div>
                            <?php endforeach; ?>
                            <?php if(empty($offres)): ?>
                            <div class="text-center py-8 text-gray-400"><i class="fas fa-inbox text-2xl mb-2"></i><p>Aucune activité récente</p></div>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <!-- Widget secondaire : prochaines relances + offre sauvegardées -->
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
                        <h3 class="font-semibold text-gray-800 mb-4 flex items-center gap-2">
                            <i class="fas fa-bell text-amber-500"></i> Rappels & conseils
                        </h3>
                        <div class="bg-amber-50 rounded-xl p-3 mb-3">
                            <div class="flex items-center gap-2">
                                <i class="fas fa-clock text-amber-600"></i>
                                <span class="text-xs text-amber-700 font-medium">Prochaine relance</span>
                            </div>
                            <p class="text-sm text-gray-700 mt-1">📌 Pensez à relancer vos candidatures envoyées il y a plus de 7 jours.</p>
                        </div>
                        <div class="bg-blue-50 rounded-xl p-3">
                            <div class="flex items-center gap-2 mb-2">
                                <i class="fas fa-lightbulb text-blue-600"></i>
                                <span class="text-xs text-blue-700 font-medium">Astuce pro</span>
                            </div>
                            <p class="text-sm text-gray-700">Votre taux de réponse est de <?php echo $tauxReponse; ?>% — Continuez à personnaliser vos candidatures !</p>
                        </div>
                        <div class="mt-4 pt-3 border-t border-gray-100">
                            <a href="<?= BASE_URL ?>//offre/create" class="flex items-center justify-between text-sm text-blue-600 hover:text-blue-800 font-medium">
                                <span>➕ Ajouter une nouvelle candidature</span>
                                <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <!-- Scripts UI/UX dynamiques (recherche, toggle vue, sidebar, sans backend) -->
    <script>
        // Sidebar mobile toggle
        const menuToggle = document.getElementById('menuToggle');
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('mobileOverlay');
        
        function openSidebar() { sidebar.classList.add('open'); overlay.classList.add('active'); document.body.style.overflow = 'hidden'; }
        function closeSidebar() { sidebar.classList.remove('open'); overlay.classList.remove('active'); document.body.style.overflow = ''; }
        
        if(menuToggle) menuToggle.addEventListener('click', openSidebar);
        
        // Recherche sur les deux inputs (filtrage)
        const searchDesktop = document.getElementById('searchInput');
        const searchMobile = document.getElementById('searchInputMobile');
        const tableBody = document.getElementById('tableBody');
        const kanbanCards = document.querySelectorAll('#kanbanView .bg-white.rounded-xl'); // cartes kanban
        
        function filterCandidatures(keyword) {
            const lowerKeyword = keyword.toLowerCase();
            // Vue tableau
            if(tableBody) {
                const rows = tableBody.querySelectorAll('tr');
                rows.forEach(row => {
                    const text = row.innerText.toLowerCase();
                    row.style.display = text.includes(lowerKeyword) ? '' : 'none';
                });
            }
            // Vue Kanban : on cache les cartes qui ne matchent pas
            const allKanbanCards = document.querySelectorAll('#kanbanView .bg-white.rounded-xl.shadow-sm');
            allKanbanCards.forEach(card => {
                const cardText = card.innerText.toLowerCase();
                card.style.display = cardText.includes(lowerKeyword) ? '' : 'none';
            });
            // Afficher un message dans les colonnes vides optionnel
        }
        
        function handleSearch(e) { filterCandidatures(e.target.value); }
        if(searchDesktop) searchDesktop.addEventListener('input', handleSearch);
        if(searchMobile) searchMobile.addEventListener('input', handleSearch);
        
        // Toggle entre Kanban et Tableau
        const kanbanBtn = document.getElementById('kanbanViewBtn');
        const tableViewBtn = document.getElementById('tableViewBtn');
        const kanbanView = document.getElementById('kanbanView');
        const tableView = document.getElementById('tableView');
        
        if(kanbanBtn && tableViewBtn) {
            kanbanBtn.addEventListener('click', () => {
                kanbanView.style.display = 'block';
                tableView.style.display = 'none';
                kanbanBtn.classList.add('bg-blue-600', 'text-white');
                kanbanBtn.classList.remove('bg-gray-100', 'text-gray-600');
                tableViewBtn.classList.add('bg-gray-100', 'text-gray-600');
                tableViewBtn.classList.remove('bg-blue-600', 'text-white');
            });
            tableViewBtn.addEventListener('click', () => {
                kanbanView.style.display = 'none';
                tableView.style.display = 'block';
                tableViewBtn.classList.add('bg-blue-600', 'text-white');
                tableViewBtn.classList.remove('bg-gray-100', 'text-gray-600');
                kanbanBtn.classList.add('bg-gray-100', 'text-gray-600');
                kanbanBtn.classList.remove('bg-blue-600', 'text-white');
            });
        }
    </script>
</body>
</html>