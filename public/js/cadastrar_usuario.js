 // Efeito visual de força da senha
            document.getElementById('newPassword').addEventListener('input', function(e) {
                const bar = document.getElementById('strengthBar');
                const val = e.target.value;
                if(val.length === 0) { bar.style.width = '0%'; }
                else if(val.length < 5) { bar.style.width = '30%'; bar.style.backgroundColor = '#ff4444'; }
                else if(val.length < 8) { bar.style.width = '60%'; bar.style.backgroundColor = '#ffbb33'; }
                else { bar.style.width = '100%'; bar.style.backgroundColor = '#00C851'; }
            });

            // Lógica de Submissão
            document.getElementById('registerForm').addEventListener('submit', function(e) {
                e.preventDefault();
                const btn = document.querySelector('.btn-register');
                
                // Efeito de feedback
                btn.innerHTML = 'Processando Registro...';
                btn.style.opacity = '0.7';

                setTimeout(() => {
                    alert('Solicitação de cadastro enviada! Aguarde a aprovação do administrador para acessar.');
                    window.location.href = "index.html";
            }, 1500);
        });

        // Movimento sutil do card conforme o mouse (Parallax)
        document.addEventListener('mousemove', (e) => {
            const moveX = (e.clientX - window.innerWidth / 2) * 0.005;
            const moveY = (e.clientY - window.innerHeight / 2) * 0.005;
            document.querySelector('.register-card').style.transform = `translate(${moveX}px, ${moveY}px)`;
        });