
$('#telefone').mask('(00) 00000-0000');
$('#cpf').mask('000.000.000-00');

const formulario = document.getElementById('formulario');

function validarCpf(valor) {

    const cpf = valor.replace(/\D/g, '');

    if (cpf.length != 11 || /^(\d)\1{10}$/.test(cpf)) {
        return false;
    }

    for (let tamanho = 9; tamanho <= 10; tamanho++) {

        let soma = 0;

        for (let i = 0; i < tamanho; i++) {
            soma += Number(cpf[i]) * (tamanho + 1 - i);
        }

        let digito = (soma * 10) % 11;

        if (digito == 10) {
            digito = 0;
        }

        if (digito != Number(cpf[tamanho])) {
            return false;
        }
    }

    return true;
}

function validarCampo(input) {

    const valor = input.value.trim();
    let mensagem = '';

    let emailregex = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;
    let celularregex = /^(\d)\1{10}$/;
    let senharegexM = /[A-Z]/;
    let senharegexm = /[a-z]/;
    let senharegexnum = /[0-9]/;
    let senharegexcaracter = /[^A-Za-z0-9\s]/;
    let nomeregex = /^[A-Za-zÀ-ÿ]+(?:\s+[A-Za-zÀ-ÿ]+)+$/;

    switch (input.id) {

        case 'nome':

            if (!valor) {
                mensagem = 'Informe o nome.';
            } else if (!nomeregex.test(valor)) {
                mensagem = 'Digite seu nome completo.';
            }

            break;

        case 'cpf':

            if (!valor) {
                mensagem = 'Informe o CPF.';
            } else if (!validarCpf(valor)) {
                mensagem = 'Informe um CPF válido.';
            }

            break;

        case 'nascimento':

            const hoje = new Date();
            const data = new Date(valor + 'T00:00:00');

            if (!valor) {
                mensagem = 'Informe sua data de nascimento.';
            } else if (isNaN(data.getTime()) || data > hoje) {
                mensagem = 'Informe uma data válida.';
            }

            break;

        case 'telefone':

            const numeros = valor.replace(/\D/g, '');

            if (!valor) {
                mensagem = 'Informe o telefone.';
            } else if (numeros.length != 11) {
                mensagem = 'Informe o telefone com DDD e 11 dígitos.';
            } else if (celularregex.test(numeros)) {
                mensagem = 'Informe um telefone válido.';
            }

            break;

        case 'email':

            if (!valor) {
                mensagem = 'Informe o e-mail.';
            } else if (!emailregex.test(valor)) {
                mensagem = 'Informe um endereço de e-mail válido.';
            }

            break;

        case 'senha':

            if (!valor) {
                mensagem = 'Crie uma senha.';
            } else if (input.value.length < 8) {
                mensagem = 'A senha deve ter pelo menos 8 caracteres.';
            }
            break;

        case 'confirmar-senha':

            if (!valor) {
                mensagem = 'Confirme sua senha.';
            } else if (input.value != document.getElementById('senha').value) {
                mensagem = 'As senhas não coincidem.';
            }

            break;
    }

    const caixa = input.closest('.grupo-campo');
    const erro = document.getElementById('erro-' + input.id);

    if (erro) {
        erro.textContent = mensagem;
    }

    if (caixa) {
        caixa.classList.toggle('campo-invalido', mensagem != '');
        caixa.classList.toggle('campo-valido', mensagem == '' && valor != '');
    }

    input.setAttribute('aria-invalid', mensagem ? 'true' : 'false');

    return mensagem == '';
}

formulario.querySelectorAll('input').forEach(function (input) {

    input.addEventListener('input', function () {

        validarCampo(input);

        if (input.id == 'senha') {

            const confirmacao = document.getElementById('confirmar-senha');

            if (confirmacao.value != '') {
                validarCampo(confirmacao);
            }
        }
    });

    input.addEventListener('blur', function () {
        validarCampo(input);
    });
});

formulario.addEventListener('submit', function (evento) {

    let formularioValido = true;
    let primeiroCampoInvalido = null;

    formulario.querySelectorAll('input').forEach(function (input) {

        const campoValido = validarCampo(input);

        if (!campoValido) {

            formularioValido = false;

            if (!primeiroCampoInvalido) {
                primeiroCampoInvalido = input;
            }
        }
    });

    if (formularioValido == false) {

        evento.preventDefault();
        primeiroCampoInvalido.focus();

    }
});
