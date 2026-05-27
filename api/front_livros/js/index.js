document.getElementById('loginForm').addEventListener('submit', async (e) => {
    e.preventDefault(); // Impede o recarregamento automático da página

    // Captura os valores digitados pelo usuário
    const emailInput = document.getElementById('username').value;
    const senhaInput = document.getElementById('password').value;
    const errorMsg = document.getElementById('error-msg');

    // Endpoint configurado no seu roteador index.php
    const API_URL = 'http://localhost/api/public/login';

    try {
        // Envia a requisição POST com os dados estruturados em JSON
        const resposta = await fetch(API_URL, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                email: emailInput,
                senha: senhaInput
            })
        });

        const resultado = await resposta.json();

        if (resposta.ok && resultado.success === 'success') {
            // Oculta alertas de erro anteriores
            errorMsg.style.display = 'none';
            
            // Salva os dados do usuário na sessão do navegador
            localStorage.setItem('usuarioLogado', JSON.stringify(resultado.user));

            alert(resultado.message);
            
            // Redireciona o usuário para o painel principal do EPI Check
            window.location.href = 'pagina_principal.html';
        } else {
            // Exibe a mensagem de erro vinda diretamente do UsuarioController.php
            errorMsg.textContent = resultado.message || 'Erro ao realizar login.';
            errorMsg.style.display = 'block';
        }

    } catch (erro) {
        // Fallback para caso o servidor Apache/XAMPP esteja offline
        errorMsg.textContent = 'Não foi possível conectar ao servidor de autenticação.';
        errorMsg.style.display = 'block';
        console.error('Erro crítico na requisição de login:', erro);
    }
});