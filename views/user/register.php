<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>FlowSpace · Créer votre compte · Rejoignez l'avenir du travail</title>
    
    <!-- Fonts & Styles -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700;14..32,800&display=swap" rel="stylesheet">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            background: radial-gradient(circle at 0% 0%, #f8fafc 0%, #eff3f8 100%);
            min-height: 100vh;
        }

        /* Animations personnalisées */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }
            to {
                opacity: 1;
            }
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }

        @keyframes float {
            0%, 100% {
                transform: translateY(0px);
            }
            50% {
                transform: translateY(-10px);
            }
        }

        .animate-fade-in-up {
            animation: fadeInUp 0.5s ease-out forwards;
        }

        .animate-fade-in {
            animation: fadeIn 0.4s ease-out forwards;
        }

        /* Loading button animation */
        .btn-loading {
            position: relative;
            pointer-events: none;
            opacity: 0.8;
        }

        .btn-loading .btn-text {
            visibility: hidden;
        }

        .btn-loading::after {
            content: "";
            position: absolute;
            width: 20px;
            height: 20px;
            top: 50%;
            left: 50%;
            margin-left: -10px;
            margin-top: -10px;
            border: 2px solid rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            border-top-color: white;
            animation: spin 0.6s linear infinite;
        }

        /* Input focus styles */
        .input-modern {
            transition: all 0.2s ease;
        }

        .input-modern:focus {
            outline: none;
            box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.1);
            border-color: #3b82f6;
        }

        /* Card hover effect */
        .card-premium {
            transition: transform 0.2s ease, box-shadow 0.3s ease;
        }

        .card-premium:hover {
            transform: translateY(-2px);
            box-shadow: 0 25px 40px -12px rgba(0, 0, 0, 0.12);
        }

        /* Social buttons hover */
        .social-btn {
            transition: all 0.2s ease;
        }

        .social-btn:hover {
            transform: translateY(-1px);
            border-color: #cbd5e1;
            background-color: #fafbfc;
        }

        /* Responsive container */
        .register-container {
            display: grid;
            grid-template-columns: 1fr;
            gap: 2rem;
            align-items: center;
        }

        /* Desktop: deux colonnes côte à côte */
        @media (min-width: 1024px) {
            .register-container {
                grid-template-columns: 1fr 1fr;
                gap: 3rem;
            }
        }

        /* Mobile optimizations */
        @media (max-width: 768px) {
            .card-premium {
                padding: 1.5rem !important;
            }
        }

        /* Transitions douces */
        a, button {
            transition: all 0.2s ease;
        }

        /* Focus visible pour accessibilité */
        input:focus-visible, button:focus-visible {
            outline: 2px solid #3b82f6;
            outline-offset: 2px;
        }

        /* Floating animation pour l'illustration */
        .floating-element {
            animation: float 6s ease-in-out infinite;
        }
    </style>
</head>
<body>
    <div style="min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 1.5rem;">
        <div style="max-width: 1280px; width: 100%; margin: 0 auto;">
            
            <!-- Grille principale : deux cartes côte à côte sur desktop -->
            <div class="register-container">
                
                <!-- SECTION BRANDING MODERNE (carte gauche) -->
                <div class="animate-fade-in-up">
                    <!-- Logo -->
                    <div style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 2rem;">
                        <div style="width: 44px; height: 44px; background: linear-gradient(135deg, #2563eb, #1e40af); border-radius: 14px; display: flex; align-items: center; justify-content: center; box-shadow: 0 6px 12px rgba(37, 99, 235, 0.2);">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M12 2L2 7L12 12L22 7L12 2Z" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M2 17L12 22L22 17" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M2 12L12 17L22 12" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </div>
                        <span style="font-weight: 700; font-size: 1.75rem; letter-spacing: -0.02em; background: linear-gradient(135deg, #0f172a, #334155); -webkit-background-clip: text; background-clip: text; color: transparent;">FlowSpace</span>
                    </div>

                    <!-- Slogan impactant pour inscription -->
                    <h1 style="font-size: clamp(2rem, 4vw, 3.2rem); font-weight: 800; letter-spacing: -0.03em; line-height: 1.2; margin-bottom: 1.25rem; background: linear-gradient(135deg, #0f172a, #1e293b); -webkit-background-clip: text; background-clip: text; color: transparent;">
                        Commencez<br><span style="background: linear-gradient(135deg, #2563eb, #10b981); -webkit-background-clip: text; background-clip: text; color: transparent;">votre transformation</span>
                    </h1>
                    
                    <p style="color: #475569; font-size: 1rem; line-height: 1.6; max-width: 28rem; margin-bottom: 1.75rem;">
                        Rejoignez des milliers d'équipes qui optimisent leur productivité quotidienne. FlowSpace simplifie la collaboration et accélère vos projets.
                    </p>

                    <!-- Illustration premium avec stats -->
                    <div class="floating-element" style="background: linear-gradient(135deg, #f1f5f9, #e2e8f0); border-radius: 1.5rem; padding: 1rem; margin-top: 0.5rem; box-shadow: 0 8px 20px rgba(0,0,0,0.05); border: 1px solid rgba(255,255,255,0.6);">
                        <div style="background: white; border-radius: 1rem; padding: 1rem;">
                            <div style="display: flex; gap: 0.5rem; margin-bottom: 1rem; border-bottom: 1px solid #e2e8f0; padding-bottom: 0.75rem;">
                                <div style="width: 10px; height: 10px; background: #10b981; border-radius: 50%;"></div>
                                <div style="width: 10px; height: 10px; background: #f59e0b; border-radius: 50%;"></div>
                                <div style="width: 10px; height: 10px; background: #ef4444; border-radius: 50%;"></div>
                                <span style="font-size: 0.7rem; color: #94a3b8; margin-left: 0.5rem; font-family: monospace;">onboarding.flowspace.app</span>
                            </div>
                            <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 1rem;">
                                <div>
                                    <div style="font-size: 1.5rem; font-weight: 700; color: #0f172a;">+247%</div>
                                    <div style="font-size: 0.7rem; color: #64748b;">productivité moyenne</div>
                                </div>
                                <div>
                                    <div style="font-size: 1.5rem; font-weight: 700; color: #0f172a;">98%</div>
                                    <div style="font-size: 0.7rem; color: #64748b;">satisfaction client</div>
                                </div>
                                <div>
                                    <div style="font-size: 1.5rem; font-weight: 700; color: #0f172a;">15min</div>
                                    <div style="font-size: 0.7rem; color: #64748b;">prise en main</div>
                                </div>
                            </div>
                            <div style="margin-top: 0.5rem;">
                                <div style="height: 6px; background: #e2e8f0; border-radius: 10px; overflow: hidden;">
                                    <div style="width: 82%; height: 100%; background: linear-gradient(90deg, #3b82f6, #10b981); border-radius: 10px;"></div>
                                </div>
                                <div style="display: flex; justify-content: space-between; margin-top: 0.5rem;">
                                    <span style="font-size: 0.7rem; color: #64748b;">Adoption équipes</span>
                                    <span style="font-size: 0.7rem; font-weight: 600; color: #0f172a;">+8200 utilisateurs</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Témoignage social -->
                    <div style="display: flex; align-items: center; gap: 0.75rem; margin-top: 1.75rem;">
                        <div style="display: flex;">
                            <div style="width: 32px; height: 32px; background: linear-gradient(135deg, #dbeafe, #bfdbfe); border: 2px solid white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 0.75rem; font-weight: 600; color: #1e40af;">JD</div>
                            <div style="width: 32px; height: 32px; background: linear-gradient(135deg, #d1fae5, #a7f3d0); border: 2px solid white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 0.75rem; font-weight: 600; color: #065f46; margin-left: -10px;">SM</div>
                            <div style="width: 32px; height: 32px; background: linear-gradient(135deg, #fed7aa, #fde68a); border: 2px solid white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 0.75rem; font-weight: 600; color: #9a3412; margin-left: -10px;">AL</div>
                            <div style="width: 32px; height: 32px; background: linear-gradient(135deg, #e0e7ff, #c7d2fe); border: 2px solid white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 0.75rem; font-weight: 600; color: #3730a3; margin-left: -10px;">MR</div>
                        </div>
                        <span style="font-size: 0.85rem; color: #475569; font-weight: 500;">Rejoint par plus de 3500 professionnels</span>
                    </div>
                </div>

                <!-- FORMULAIRE D'INSCRIPTION PREMIUM (carte droite) -->
                <div>
                    <div class="card-premium" style="background: rgba(255, 255, 255, 0.96); backdrop-filter: blur(10px); border-radius: 2rem; padding: 2rem; box-shadow: 0 20px 35px -12px rgba(0, 0, 0, 0.1), 0 1px 2px rgba(0, 0, 0, 0.02); border: 1px solid rgba(255, 255, 255, 0.8);">
                        
                        <!-- En-tête formulaire -->
                        <div style="margin-bottom: 1.75rem;">
                            <h2 style="font-size: 1.75rem; font-weight: 600; letter-spacing: -0.02em; color: #0f172a;">Créez votre compte</h2>
                            <p style="color: #64748b; font-size: 0.875rem; margin-top: 0.25rem;">Commencez gratuitement, aucune carte bancaire requise</p>
                        </div>

                        <!-- Affichage erreur PHP (conservé intact) -->
                        <?php if(isset($error)): ?>
                            <div style="background: #fef2f2; border: 1px solid #fecaca; border-radius: 0.75rem; padding: 0.75rem 1rem; margin-bottom: 1.5rem;">
                                <p style="color: #dc2626; font-size: 0.875rem; display: flex; align-items: center; gap: 0.5rem;">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                                    <?php echo $error ?>
                                </p>
                            </div>
                        <?php endif; ?>

                        <!-- Formulaire avec conservation méthode POST et tous les champs -->
                        <form method="post" id="registerForm">
                            <!-- Champ Nom complet -->
                            <div style="margin-bottom: 1.25rem;">
                                <label for="nom" style="display: block; font-size: 0.875rem; font-weight: 500; color: #334155; margin-bottom: 0.5rem;">Nom complet</label>
                                <div style="position: relative;">
                                    <div style="position: absolute; left: 0.875rem; top: 50%; transform: translateY(-50%); pointer-events: none;">
                                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#94a3b8" stroke-width="1.5">
                                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                                            <circle cx="12" cy="7" r="4"/>
                                        </svg>
                                    </div>
                                    <input type="text" name="nom" id="nom" required
                                        class="input-modern"
                                        style="width: 100%; padding: 0.75rem 0.875rem 0.75rem 2.5rem; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 0.75rem; font-size: 0.875rem; transition: all 0.2s;"
                                        placeholder="Jean Dupont" autocomplete="name"
                                        value="<?php echo isset($_POST['nom']) ? htmlspecialchars($_POST['nom']) : ''; ?>">
                                </div>
                                <div id="nomError" style="color: #ef4444; font-size: 0.75rem; margin-top: 0.25rem; display: none;"></div>
                            </div>

                            <!-- Champ Email -->
                            <div style="margin-bottom: 1.25rem;">
                                <label for="email" style="display: block; font-size: 0.875rem; font-weight: 500; color: #334155; margin-bottom: 0.5rem;">Adresse email</label>
                                <div style="position: relative;">
                                    <div style="position: absolute; left: 0.875rem; top: 50%; transform: translateY(-50%); pointer-events: none;">
                                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#94a3b8" stroke-width="1.5">
                                            <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
                                            <polyline points="22,6 12,13 2,6"/>
                                        </svg>
                                    </div>
                                    <input type="email" name="email" id="email" required
                                        class="input-modern"
                                        style="width: 100%; padding: 0.75rem 0.875rem 0.75rem 2.5rem; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 0.75rem; font-size: 0.875rem; transition: all 0.2s;"
                                        placeholder="alex@exemple.com" autocomplete="email"
                                        value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                                </div>
                                <div id="emailError" style="color: #ef4444; font-size: 0.75rem; margin-top: 0.25rem; display: none;"></div>
                            </div>

                            <!-- Champ Mot de passe -->
                            <div style="margin-bottom: 1.25rem;">
                                <label for="password" style="display: block; font-size: 0.875rem; font-weight: 500; color: #334155; margin-bottom: 0.5rem;">Mot de passe</label>
                                <div style="position: relative;">
                                    <div style="position: absolute; left: 0.875rem; top: 50%; transform: translateY(-50%); pointer-events: none;">
                                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#94a3b8" stroke-width="1.5">
                                            <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                                            <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                                        </svg>
                                    </div>
                                    <input type="password" name="password" id="password" required
                                        class="input-modern"
                                        style="width: 100%; padding: 0.75rem 0.875rem 0.75rem 2.5rem; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 0.75rem; font-size: 0.875rem; transition: all 0.2s;"
                                        placeholder="Créer un mot de passe sécurisé" autocomplete="new-password">
                                </div>
                                <div id="passwordError" style="color: #ef4444; font-size: 0.75rem; margin-top: 0.25rem; display: none;"></div>
                                <div style="font-size: 0.7rem; color: #94a3b8; margin-top: 0.3rem;">Minimum 6 caractères</div>
                            </div>

                            <!-- Champ Domaine / Entreprise -->
                            <div style="margin-bottom: 1.5rem;">
                                <label for="domaine" style="display: block; font-size: 0.875rem; font-weight: 500; color: #334155; margin-bottom: 0.5rem;">Domaine / Entreprise</label>
                                <div style="position: relative;">
                                    <div style="position: absolute; left: 0.875rem; top: 50%; transform: translateY(-50%); pointer-events: none;">
                                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#94a3b8" stroke-width="1.5">
                                            <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>
                                            <polyline points="9 22 9 12 15 12 15 22"/>
                                        </svg>
                                    </div>
                                    <input type="text" name="domaine" id="domaine" required
                                        class="input-modern"
                                        style="width: 100%; padding: 0.75rem 0.875rem 0.75rem 2.5rem; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 0.75rem; font-size: 0.875rem; transition: all 0.2s;"
                                        placeholder="TechCorp, Freelance, Marketing..." autocomplete="organization"
                                        value="<?php echo isset($_POST['domaine']) ? htmlspecialchars($_POST['domaine']) : ''; ?>">
                                </div>
                                <div id="domaineError" style="color: #ef4444; font-size: 0.75rem; margin-top: 0.25rem; display: none;"></div>
                            </div>

                            <!-- Bouton Inscription avec loading animé -->
                            <button type="submit" id="registerButton"
                                style="width: 100%; background: linear-gradient(135deg, #2563eb, #1d4ed8); color: white; font-weight: 600; padding: 0.875rem; border: none; border-radius: 0.875rem; font-size: 0.9375rem; cursor: pointer; transition: all 0.2s; margin-bottom: 1.5rem; display: flex; align-items: center; justify-content: center; gap: 0.5rem;"
                                onmouseover="this.style.transform='translateY(-1px)'; this.style.boxShadow='0 8px 20px rgba(37,99,235,0.3)'"
                                onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none'">
                                <span class="btn-text">Créer mon compte</span>
                                <svg class="btn-text" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <line x1="5" y1="12" x2="19" y2="12"/>
                                    <polyline points="12 5 19 12 12 19"/>
                                </svg>
                            </button>

                            <!-- Séparateur élégant -->
                            <div style="position: relative; margin: 1.5rem 0; text-align: center;">
                                <div style="position: absolute; top: 50%; left: 0; right: 0; height: 1px; background: #e2e8f0;"></div>
                                <span style="position: relative; background: white; padding: 0 0.75rem; font-size: 0.75rem; color: #94a3b8;">ou inscrivez-vous avec</span>
                            </div>

                            <!-- Boutons sociaux -->
                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.75rem; margin-bottom: 1.5rem;">
                                <button type="button" id="googleRegisterBtn"
                                    class="social-btn"
                                    style="display: flex; align-items: center; justify-content: center; gap: 0.5rem; padding: 0.625rem; background: white; border: 1px solid #e2e8f0; border-radius: 0.75rem; font-size: 0.875rem; font-weight: 500; color: #334155; cursor: pointer; transition: all 0.2s;">
                                    <svg width="18" height="18" viewBox="0 0 24 24">
                                        <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"/>
                                        <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/>
                                        <path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z" fill="#FBBC05"/>
                                        <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"/>
                                    </svg>
                                    <span>Google</span>
                                </button>
                                <button type="button" id="linkedinRegisterBtn"
                                    class="social-btn"
                                    style="display: flex; align-items: center; justify-content: center; gap: 0.5rem; padding: 0.625rem; background: white; border: 1px solid #e2e8f0; border-radius: 0.75rem; font-size: 0.875rem; font-weight: 500; color: #334155; cursor: pointer; transition: all 0.2s;">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="#0A66C2">
                                        <path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 01-2.063-2.065 2.064 2.064 0 112.063 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C0.792 0 0 0.774 0 1.729v20.542C0 23.227 0.792 24 1.771 24h20.451c0.979 0 1.771-0.773 1.771-1.729V1.729C24 0.774 23.204 0 22.225 0z"/>
                                    </svg>
                                    <span>LinkedIn</span>
                                </button>
                            </div>

                            <!-- Lien vers connexion -->
                            <div style="text-align: center;">
                                <p style="font-size: 0.875rem; color: #64748b;">
                                    Déjà inscrit ?
                                    <a href="<?= BASE_URL ?>/user/login" id="loginLink" style="color: #3b82f6; text-decoration: none; font-weight: 600; margin-left: 0.25rem; transition: color 0.2s;">Connectez-vous →</a>
                                </p>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Script pour animations et validation front-end moderne -->
    <script>
        (function() {
            const form = document.getElementById('registerForm');
            const nomInput = document.getElementById('nom');
            const emailInput = document.getElementById('email');
            const passwordInput = document.getElementById('password');
            const domaineInput = document.getElementById('domaine');
            const registerBtn = document.getElementById('registerButton');
            
            const nomErrorDiv = document.getElementById('nomError');
            const emailErrorDiv = document.getElementById('emailError');
            const passwordErrorDiv = document.getElementById('passwordError');
            const domaineErrorDiv = document.getElementById('domaineError');
            
            // Nettoyer les erreurs
            function clearErrors() {
                if(nomErrorDiv) nomErrorDiv.style.display = 'none';
                if(emailErrorDiv) emailErrorDiv.style.display = 'none';
                if(passwordErrorDiv) passwordErrorDiv.style.display = 'none';
                if(domaineErrorDiv) domaineErrorDiv.style.display = 'none';
                
                if(nomInput) nomInput.style.borderColor = '#e2e8f0';
                if(emailInput) emailInput.style.borderColor = '#e2e8f0';
                if(passwordInput) passwordInput.style.borderColor = '#e2e8f0';
                if(domaineInput) domaineInput.style.borderColor = '#e2e8f0';
            }
            
            function showFieldError(field, message) {
                if(field === 'nom' && nomErrorDiv) {
                    nomErrorDiv.innerText = message;
                    nomErrorDiv.style.display = 'block';
                    nomInput.style.borderColor = '#ef4444';
                } else if(field === 'email' && emailErrorDiv) {
                    emailErrorDiv.innerText = message;
                    emailErrorDiv.style.display = 'block';
                    emailInput.style.borderColor = '#ef4444';
                } else if(field === 'password' && passwordErrorDiv) {
                    passwordErrorDiv.innerText = message;
                    passwordErrorDiv.style.display = 'block';
                    passwordInput.style.borderColor = '#ef4444';
                } else if(field === 'domaine' && domaineErrorDiv) {
                    domaineErrorDiv.innerText = message;
                    domaineErrorDiv.style.display = 'block';
                    domaineInput.style.borderColor = '#ef4444';
                }
            }
            
            // Validation front moderne
            function validateFormFront() {
                let isValid = true;
                clearErrors();
                
                const nom = nomInput ? nomInput.value.trim() : '';
                const email = emailInput ? emailInput.value.trim() : '';
                const password = passwordInput ? passwordInput.value.trim() : '';
                const domaine = domaineInput ? domaineInput.value.trim() : '';
                
                if(!nom) {
                    showFieldError('nom', 'Veuillez entrer votre nom complet.');
                    isValid = false;
                } else if(nom.length < 2) {
                    showFieldError('nom', 'Nom trop court (minimum 2 caractères).');
                    isValid = false;
                }
                
                if(!email) {
                    showFieldError('email', 'L\'adresse email est requise.');
                    isValid = false;
                } else if(!/^[^\s@]+@([^\s@.,]+\.)+[^\s@.,]{2,}$/i.test(email)) {
                    showFieldError('email', 'Veuillez entrer une adresse email valide (ex: nom@domaine.com).');
                    isValid = false;
                }
                
                if(!password) {
                    showFieldError('password', 'Le mot de passe est requis.');
                    isValid = false;
                } else if(password.length < 6) {
                    showFieldError('password', 'Le mot de passe doit contenir au moins 6 caractères.');
                    isValid = false;
                }
                
                if(!domaine) {
                    showFieldError('domaine', 'Veuillez indiquer votre domaine ou entreprise.');
                    isValid = false;
                }
                
                return isValid;
            }
            
            // Loading animation sur le bouton lors de la soumission
            if(form) {
                form.addEventListener('submit', function(e) {
                    if(!validateFormFront()) {
                        e.preventDefault();
                        return false;
                    }
                    
                    // Ajouter l'animation de loading
                    registerBtn.classList.add('btn-loading');
                    registerBtn.disabled = true;
                    
                    // Timeout de sécurité pour réactiver le bouton si la réponse tarde
                    setTimeout(function() {
                        if(registerBtn.classList.contains('btn-loading')) {
                            registerBtn.classList.remove('btn-loading');
                            registerBtn.disabled = false;
                        }
                    }, 8000);
                    
                    return true;
                });
            }
            
            // Input events pour nettoyer les erreurs en temps réel
            const inputs = [
                { el: nomInput, error: nomErrorDiv },
                { el: emailInput, error: emailErrorDiv },
                { el: passwordInput, error: passwordErrorDiv },
                { el: domaineInput, error: domaineErrorDiv }
            ];
            
            inputs.forEach(({el, error}) => {
                if(el && error) {
                    el.addEventListener('input', function() {
                        if(error.style.display === 'block') {
                            error.style.display = 'none';
                            el.style.borderColor = '#e2e8f0';
                        }
                    });
                }
            });
            
            // Boutons sociaux (simulation UX)
            const googleBtn = document.getElementById('googleRegisterBtn');
            const linkedinBtn = document.getElementById('linkedinRegisterBtn');
            
            if(googleBtn) {
                googleBtn.addEventListener('click', function() {
                    alert('🔐 Inscription avec Google — Intégration OAuth prête pour votre backend');
                });
            }
            
            if(linkedinBtn) {
                linkedinBtn.addEventListener('click', function() {
                    alert('💼 Inscription avec LinkedIn — Authentification professionnelle sécurisée');
                });
            }
            
            // Hover effet pour le lien de connexion
            const loginLink = document.getElementById('loginLink');
            if(loginLink) {
                loginLink.addEventListener('mouseenter', function() {
                    this.style.color = '#1d4ed8';
                });
                loginLink.addEventListener('mouseleave', function() {
                    this.style.color = '#3b82f6';
                });
            }
        })();
    </script>
</body>
</html>