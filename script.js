/* ====================================== */
/* VARIÁVEIS */
/* ====================================== */

let itens = 0;
let total = 0;
let carrinho = [];

/* ====================================== */
/* TODOS OS PRODUTOS */
/* ====================================== */

const produtos = {

  "Café Tradicional": 4,
  "Cafe com Leite": 5,
  "cappuccino": 7,
  "Cafe gelado": 4,

  "Suco de Laranja": 6,
  "Suco de Abacaxi": 6,
  "Suco de Morango": 6,
  "Suco de Manga": 6,

  "Pao de Queijo": 5,
  "Coxinha": 6,
  "Enroladinho": 5,
  "Cuscuz Recheado": 10,
  "Misto Quente": 8,
  "Hambúrguer Artesanal": 22,

  "Bolo de Milho": 24.99,
  "Bolo de Coco": 29.99,
  "Bolo de Chocolate": 24.99,
  "Pudim": 19.99,

  "Coca-Cola": 6.99,
  "Guaraná": 6.49,
  "Fanta-Laranja": 6.99,
  "Fanta-Uva": 6.99,
  "Água Mineral": 3.99
};



/* ====================================== */
/* ABRIR CARRINHO AO CLICAR NO CARRINHO */
/* ====================================== */

function toggleCarrinho(){

  document
  .getElementById("carrinho")
  .classList
  .toggle("ativo");
}





/* ====================================== */
/* FECHAR CARRINHO AO CLICAR NO CARRINHO  */
/* ====================================== */

function fecharCarrinho(){

  document
  .getElementById("carrinho")
  .classList
  .remove("ativo");
}

/* ====================================== */
/* FINALIZAR PEDIDO */
async function finalizarPedido(){

    if(carrinho.length == 0){
        alert("Carrinho vazio");
        return;
    }

    try{

        const pagamento = await fetch("api/pagamento.php");
        const retornoPagamento = await pagamento.json();

        if(retornoPagamento.status !== "APROVADO"){
            alert("Pagamento recusado");
            return;
        }

        const resposta = await fetch("api/pedidos.php", {
            method:"POST",
            headers:{
                "Content-Type":"application/json"
            },
            body: JSON.stringify({
                carrinho: carrinho,
                canalPedido: "SITE"
            })
        });

        const dados = await resposta.json();

        alert("Pagamento aprovado!\n\n" + dados.mensagem);

    }catch(erro){
        console.log(erro);
        alert("Erro no pedido");
    }
}

/* ADICIONAR PRODUTO AO CARRINHO */

function adicionarCarrinho(produto){

  let preco = produtos[produto];

  carrinho.push({ nome: produto, preco: preco, quantidade: 1 });

  let lista =
  document.getElementById("lista-carrinho");

  let produtoExistente =
  document.getElementById(produto);

  /* SE O PRODUTO JÁ EXISTIR */

  if(produtoExistente){

    let qtdElemento =
    produtoExistente.querySelector(".quantidade");

    let quantidadeAtual =
    Number(qtdElemento.innerText);

    qtdElemento.innerText =
    quantidadeAtual + 1;
  }

  /* SE NÃO EXISTIR */

  else{

    let item =
    document.createElement("div");

    item.classList.add("item-carrinho");

    item.id = produto;

    item.innerHTML = `

      <div class="info-produto">

        <h4>${produto}</h4>

        <p>
          R$ ${preco.toFixed(2)}
        </p>

      </div>

      <div class="controle">

        <button onclick="diminuirQuantidade('${produto}', ${preco})">
          -
        </button>

        <span class="quantidade">
          1
        </span>

        <button onclick="aumentarQuantidade('${produto}', ${preco})">
          +
        </button>

      </div>

    `;

    lista.appendChild(item);
  }

  itens++;

  total += preco;

  atualizarCarrinho();

}

/* ====================================== */
/* AUMENTAR QUANTIDADE DE PRODUTOS COM BOTAO + E - */
/* ====================================== */

function aumentarQuantidade(produto, preco){

  let item =
  document.getElementById(produto);

  let qtdElemento =
  item.querySelector(".quantidade");

  let quantidadeAtual =
  Number(qtdElemento.innerText);

  qtdElemento.innerText =
  quantidadeAtual + 1;

  itens++;

  total += preco;

  atualizarCarrinho();
}

/* ====================================== */
/* DIMINUIR QUANTIDADE DE PRODUTOS */
/* ====================================== */

function diminuirQuantidade(produto, preco){

  let item =
  document.getElementById(produto);

  let qtdElemento =
  item.querySelector(".quantidade");

  let quantidadeAtual =
  Number(qtdElemento.innerText);

  /* DIMINUIR */

  if(quantidadeAtual > 1){

    qtdElemento.innerText =
    quantidadeAtual - 1;

  }

  /* REMOVER ITENS */

  else{

    item.remove();
  }

  itens--;

  total -= preco;

  atualizarCarrinho();
}

/* ====================================== */
/* ATUALIZAR CARRINHO */
/* ====================================== */

function atualizarCarrinho(){

  document
  .getElementById("contador")
  .innerText = itens;

  document
  .getElementById("total")
  .innerText =
  total.toFixed(2);
}

async function carregarProdutos(){

    const resposta =
    await fetch("api/produtos.php");

    const produtos =
    await resposta.json();

    console.log(produtos);
}

carregarProdutos();