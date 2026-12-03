
const API = "../back/index.php";

function escapar(valor) {
    return String(valor ?? "").replace(/[&<>"']/g, caractere => ({
        "&": "&amp;",
        "<": "&lt;",
        ">": "&gt;",
        '"': "&quot;",
        "'": "&#039;"
    })[caractere]);
}

function dinheiro(valor) {
    return Number(valor || 0).toLocaleString("pt-BR", {
        style: "currency",
        currency: "BRL"
    });
}

async function buscar(rota) {
    const resposta = await fetch(`${API}?rota=${rota}`);

    if (!resposta.ok) {
        throw new Error(`Erro ao consultar ${rota}`);
    }

    const dados = await resposta.json();

    if (!Array.isArray(dados)) {
        throw new Error(dados.erro || `Resposta inválida em ${rota}`);
    }

    return dados;
}

function mostrarVazio(id, colunas, texto = "Nenhum registro encontrado.") {
    document.getElementById(id).innerHTML =
        `<tr><td colspan="${colunas}">${texto}</td></tr>`;
}

function renderizar(id, dados, colunas, montarLinha) {
    const elemento = document.getElementById(id);

    if (!dados.length) {
        mostrarVazio(id, colunas);
        return;
    }

    elemento.innerHTML = dados.map(montarLinha).join("");
}

async function carregarDados() {
    const mensagem = document.getElementById("mensagem");
    mensagem.textContent = "Carregando dados...";

    try {
        const [usuarios, criptos, carteiras, transacoes, historico] =
            await Promise.all([
                buscar("usuario"),
                buscar("criptomoeda"),
                buscar("carteira"),
                buscar("transacao"),
                buscar("historico")
            ]);

        document.getElementById("total-usuarios").textContent = usuarios.length;
        document.getElementById("total-criptos").textContent = criptos.length;
        document.getElementById("total-carteiras").textContent = carteiras.length;
        document.getElementById("total-transacoes").textContent = transacoes.length;

        const precos = {};

        historico.forEach(item => {
            const id = item.id_cripto;
            if (!precos[id] || item.data_hora > precos[id].data_hora) {
                precos[id] = item;
            }
        });

        const linhaCripto = moeda => {
            const preco = precos[moeda.id_cripto];

            return `<tr>
                <td>${escapar(moeda.nome)}</td>
                <td>${preco ? dinheiro(preco.valor_atual) : "Sem registro"}</td>
                <td>${moeda.site ? escapar(moeda.site) : "—"}</td>
            </tr>`;
        };

        renderizar("dashboard-criptos", criptos, 3, linhaCripto);

        renderizar("lista-criptos", criptos, 4, moeda => {
            const preco = precos[moeda.id_cripto];

            return `<tr>
                <td>${escapar(moeda.nome)}</td>
                <td>${escapar(moeda.descricao || "—")}</td>
                <td>${preco ? dinheiro(preco.valor_atual) : "Sem registro"}</td>
                <td>${escapar(moeda.site || "—")}</td>
            </tr>`;
        });

        renderizar("lista-usuarios", usuarios, 5, usuario => `
            <tr>
                <td>${escapar(usuario.nome)}</td>
                <td>${escapar(usuario.email)}</td>
                <td>${escapar(usuario.telefone)}</td>
                <td>${escapar(usuario.cidade)}</td>
                <td>${escapar(usuario.estado)}</td>
            </tr>
        `);

        renderizar("lista-carteiras", carteiras, 4, carteira => `
            <tr>
                <td>${escapar(carteira.nome_usuario)}</td>
                <td>${escapar(carteira.nome_criptomoeda)}</td>
                <td>${escapar(carteira.quantidade)}</td>
                <td>${dinheiro(carteira.valor_medio)}</td>
            </tr>
        `);

        renderizar("lista-transacoes", transacoes, 6, transacao => `
            <tr>
                <td>${escapar(transacao.nome_usuario)}</td>
                <td>${escapar(transacao.nome_criptomoeda)}</td>
                <td>${escapar(transacao.tipo)}</td>
                <td>${escapar(transacao.quantidade)}</td>
                <td>${dinheiro(transacao.valor_total)}</td>
                <td>${escapar(transacao.data_transacao)}</td>
            </tr>
        `);

        renderizar("lista-historico", historico, 3, item => `
            <tr>
                <td>${escapar(item.nome_criptomoeda)}</td>
                <td>${dinheiro(item.valor_atual)}</td>
                <td>${escapar(item.data_hora)}</td>
            </tr>
        `);

        mensagem.textContent = "Dados carregados com sucesso!";
    } catch (erro) {
        mensagem.textContent =
            "Não foi possível carregar os dados. Confira se o Laragon está ligado e se as rotas do backend estão funcionando.";
        console.error(erro);
    }
}

document.querySelectorAll(".nav-item").forEach(botao => {
    botao.addEventListener("click", () => {
        document.querySelectorAll(".nav-item").forEach(item => {
            item.classList.remove("active");
        });

        document.querySelectorAll(".page").forEach(pagina => {
            pagina.classList.remove("active");
        });

        botao.classList.add("active");

        const pagina = botao.dataset.page;
        document.getElementById(pagina).classList.add("active");

        const titulos = {
            dashboard: "Dashboard",
            criptomoedas: "Criptomoedas",
            carteiras: "Carteiras",
            transacoes: "Transações",
            historico: "Histórico de preços",
            usuarios: "Usuários"
        };

        document.getElementById("page-title").textContent = titulos[pagina];
    });
});

carregarDados();
