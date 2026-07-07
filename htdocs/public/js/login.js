function fazerLogin(){
    const campoNome = document.getElementById('nome');
    const campoSenha = document.getElementById('senha');
    const msg_output = document.getElementById('mensagem');

    let formularioValido = true;

    if(campoNome.value.trim() === ''){
        campoNome.classList.add('erro_border');
        formularioValido = false;
    } else {
        campoNome.classList.remove('erro_border');
    }

    if(campoSenha.value.trim() === ''){
        campoSenha.classList.add('erro_border');
        formularioValido = false;
    } else {
        campoSenha.classList.remove('erro_border');
    }

    if(!formularioValido){
        msg_output.textContent = 'Preencha todos os campos obrigatórios.';
        msg_output.className = 'msg_erro';
        console.log('Formulário inválido: campos obrigatórios não preenchidos.');
    } else {
        console.log('Verificando com o banco de dados...');
        logar_db(campoNome.value.trim(), campoSenha.value.trim());
    }
}

function logar_db(nome, senha){
    const msg_output = document.getElementById('mensagem');

    fetch('index.php?page=logar', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({
            nome: nome,
            senha: senha,
        }),
    })
    .then(async response => {
        const data = await response.json().catch(() => ({}));

        if (!response.ok) {
            msg_output.textContent = data.erro || 'Usuário ou senha inválidos.';
            msg_output.className = 'msg_erro';
            return;
        }

        msg_output.textContent = data.sucesso || 'Login efetuado com sucesso.';
        msg_output.className = 'msg_sucesso';

        setTimeout(() => {
            document.getElementById('viewlogin').close();
            window.location.reload();
        }, 800);
    })
    .catch(erro => {
        msg_output.textContent = 'Erro de rede ou falha na requisição.';
        msg_output.className = 'msg_erro';
        console.error('Erro de rede ou falha na requisição:', erro);
    });
}

