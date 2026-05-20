 document.getElementById('loginForm').addEventListener('submit', function(e) {
                e.preventDefault();
                
                const user = document.getElementById('username').value;
                const pass = document.getElementById('password').value;
                const btn = document.querySelector('.btn-login');
                const errorMsg = document.getElementById('error-msg');

                // Simulação de carregamento (Feedback Visual)
                btn.innerHTML = 'Validando...';
                btn.disabled = true;

                setTimeout(() => {
                    // Lógica de autenticação fictícia para o MVP
                    if(user === "admin" && pass === "1234") {
                        // Simula redirecionamento conforme PACIF (Página Inicial Administrador)
                        window.location.href = "pagina_admin.html";
                    } else if(user === "funcionario" && pass === "1234") {
                        // Simula redirecionamento para o fluxo de verificação de EPI
                        window.location.href = "verificacao_epi.html";
                    } else {
                        // Feedback de erro
                        errorMsg.style.display = 'block';
                        btn.innerHTML = 'Acessar Sistema';
                        btn.disabled = false;
                        
                        // Efeito de vibração no card se falhar
                        const card = document.querySelector('.login-card');
                        card.style.animation = 'none';
                        card.offsetHeight; /* trigger reflow */
                        card.style.border = '2px solid #ff4444';
                        setTimeout(() => card.style.border = '2px solid var(--primary-yellow)', 500);
                    }
                }, 1200);
            });

            // Efeito sutil de movimento no fundo com o mouse
            document.addEventListener('mousemove', (e) => {
                const moveX = (e.clientX - window.innerWidth / 2) * 0.01;
                const moveY = (e.clientY - window.innerHeight / 2) * 0.01;
                document.querySelector('.login-card').style.transform = `translate(${moveX}px, ${moveY}px)`;
            });