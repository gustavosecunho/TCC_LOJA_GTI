<template>
  <div class="carrinho-page">
    <div class="carrinho-container">

      <!-- Lista de produtos -->
      <div class="produtos-lista">
        <div v-for="item in produtos" :key="item.id" class="produto-card">
          <input type="checkbox" v-model="item.selecionado" class="selecionar-item" />
          <img :src="item.imagem" :alt="item.nome" class="produto-img" />
          <div class="produto-info">
            <h3>{{ item.nome }}</h3>
            <p>Preço unitário: R$ {{ item.preco.toFixed(2) }}</p>

            <!-- Quantidade -->
            <div class="quantidade">
              <label>Qtd:</label>
              <input
                type="number"
                :value="item.quantidade"
                min="1"
                @input="atualizarQuantidade(item, $event.target.value)"
              />

            </div>

            <!-- Total do item -->
            <p class="preco-total-item">
              Total: R$ {{ (item.preco * item.quantidade).toFixed(2) }}
            </p>

            <div class="produto-acoes">
              <button @click="removerItem(item.carrinho_id)">Remover</button>
            </div>
          </div>
        </div>
      </div>

      <!-- Resumo da compra -->
      <div class="resumo-compra">
        <h2>Resumo da compra</h2>

        <!-- botao remove tudo -->
        <div class="remover-todos-box">
          <button class="btn-remover-todos" @click="removerTodosItens">
            🗑️ Remover Todos os Itens
          </button>
        </div>

        <p>Itens selecionados: {{ totalItensSelecionados }}</p>
        <p>Total dos produtos: R$ {{ totalProdutos.toFixed(2) }}</p>
        <p>Frete: R$ {{ frete.toFixed(2) }}</p>
        <p><strong>Total: R$ {{ totalCompra.toFixed(2) }}</strong></p>
        <button class="btn-finalizar" @click="irParaConfirmar">Finalizar Compra</button>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from "vue";
import axios from "axios";
import { useRouter } from "vue-router";

const router = useRouter();

const produtos = ref([]);
const frete = ref(5.0);
const userId = ref(null);

onMounted(async () => {
  const userData = JSON.parse(localStorage.getItem("user"));

  if (!userData) {
    console.warn("Usuário não encontrado no localStorage");
    return;
  }

  userId.value = userData.id; 

  console.log("ID do usuário carregado:", userId.value);

  await carregarCarrinho();
});


async function carregarCarrinho() {
  try {
    const response = await axios.get(`http://127.0.0.1:8000/api/carrinho/${userId.value}`);
    if (response.data.itens) {
      produtos.value = response.data.itens.map((i) => ({
        carrinho_id: i.id,        // ✅ ID do item no carrinho
        produto_id: i.produto.id,
        nome: i.produto.nome,
        preco: parseFloat(i.produto.preco),
        imagem: i.produto.imagem,
        quantidade: i.quantidade,
        selecionado: true,
      }));
    } else {
      produtos.value = [];
    }
  } catch (error) {
    console.error("Erro ao carregar carrinho:", error);
    produtos.value = [];
  }
}

const totalItensSelecionados = computed(() =>
  produtos.value.filter((p) => p.selecionado).reduce((acc, p) => acc + Number(p.quantidade), 0)
);

const totalProdutos = computed(() =>
  produtos.value.reduce((acc, p) => (p.selecionado ? acc + Number(p.preco) * Number(p.quantidade) : acc), 0)
);

const totalCompra = computed(() => totalProdutos.value + frete.value);

//remover item expecifico do carrinnho 
async function removerItem(carrinhoId) {
  // 🔎 encontra o item no carrinho
  const item = produtos.value.find(p => p.carrinho_id === carrinhoId);

  if (!item) {
    alert("Item não encontrado no carrinho.");
    return;
  }

  const nomeProduto = item.nome;
  const quantidadeProduto = item.quantidade;

  try {
    await axios.post("http://127.0.0.1:8000/api/carrinho/remover", {
      item_id: carrinhoId
    });

    // 🔄 Recarrega o carrinho
    await carregarCarrinho();

    // ✅ Alert amigável
    alert(
      `🗑️ Item removido com sucesso!\n\n` +
      `Produto: ${nomeProduto}\n` +
      `Quantidade removida: ${quantidadeProduto}`
    );

  } catch (error) {
    console.error("Erro ao remover item:", error.response?.data || error);
    alert("❌ Não foi possível remover o item.");
  }
}

//remover todos os itens do carrinho 
async function removerTodosItens() {
  if (produtos.value.length === 0) {
    alert("O carrinho já está vazio.");
    return;
  }

  const confirmacao = confirm(
    "Tem certeza que deseja remover TODOS os itens do carrinho?"
  );

  if (!confirmacao) return;

  try {
    // remove item por item (compatível com seu backend atual)
    for (const item of produtos.value) {
      await axios.post("http://127.0.0.1:8000/api/carrinho/remover", {
        item_id: item.carrinho_id
      });
    }

    await carregarCarrinho();

    alert("🧹 Todos os itens foram removidos do carrinho!");

  } catch (error) {
    console.error("Erro ao remover todos os itens:", error);
    alert("❌ Erro ao remover todos os itens.");
  }
}

function irParaConfirmar() {
  if (totalItensSelecionados.value === 0) {
    alert("Selecione pelo menos um produto!");
    return;
  }
  router.push("/confirmarcompra");
}

async function atualizarQuantidade(item, novoValor) {
  const quantidade = Number(novoValor);
  item.quantidade = quantidade; // atualiza visual

  try {
    await axios.post("http://127.0.0.1:8000/api/carrinho/atualizar-quantidade", {
      item_id: item.carrinho_id,
      quantidade
    });
    console.log("Quantidade atualizada no banco");
  } catch (error) {
    console.error("Erro ao atualizar quantidade:", error);
    alert("Erro ao atualizar quantidade");
    await carregarCarrinho(); // rollback visual
  }
}


</script>


<style scoped>
.carrinho-page {
  display: flex;
  justify-content: center;
  padding: 100px 20px 40px;
  background-color: #f5f5f5;
  min-height: 100vh;
  box-sizing: border-box;
}

.carrinho-container {
  display: flex;
  gap: 20px;
  width: 100%;
  max-width: 1200px;
  flex-wrap: wrap;
}

/* Lista de produtos */
.produtos-lista {
  flex: 2;
  display: flex;
  flex-direction: column;
  gap: 15px;
}

.produto-card {
  display: flex;
  gap: 15px;
  background: white;
  padding: 15px;
  border-radius: 8px;
  align-items: center;
  box-shadow: 0 4px 10px rgba(0,0,0,0.05);
}

.produto-img {
  width: 100px;
  height: 100px;
  object-fit: cover;
  border-radius: 6px;
}

.produto-info h3 {
  margin: 0;
  font-size: 18px;
}

.produto-info p {
  margin: 5px 0;
}

.produto-info .preco-total-item {
  font-weight: bold;
  color: #28a745;
}

.quantidade {
  margin: 5px 0;
  display: flex;
  align-items: center;
  gap: 8px;
}

.quantidade input {
  width: 60px;
  padding: 4px;
  text-align: center;
}

.produto-acoes button {
  background: #ff4d4d;
  border: none;
  padding: 5px 10px;
  color: white;
  border-radius: 5px;
  cursor: pointer;
}

.produto-acoes button:hover {
  background: #830404;
}

.selecionar-item {
  width: 20px;
  height: 20px;
  cursor: pointer;
}



/* Botão remover todos */
.btn-remover-todos {
  background-color: #ff0000;
  border: none;
  color: white;
  font-weight: bold;
  padding: 10px 14px;
  border-radius: 6px;
  cursor: pointer;
  width: 100%;
  transition: background-color 0.2s ease;
}

.btn-remover-todos:hover {
  background-color: #830404;
}


/* Resumo da compra */
.resumo-compra {
  flex: 1;
  background: white;
  padding: 20px;
  border-radius: 10px;
  height: fit-content;
  box-shadow: 0 4px 12px rgba(0,0,0,0.1);
  display: flex;
  flex-direction: column;
  gap: 10px;
}

.btn-finalizar {
  padding: 12px;
  background: #007bff;
  color: white;
  font-weight: bold;
  border: none;
  border-radius: 6px;
  cursor: pointer;
  margin-top: 10px;
}

.btn-finalizar:hover {
  background: #0056b3;
}
/* Responsivo */
@media (max-width: 900px) {
  .carrinho-container {
    flex-direction: column;
  }

  /* Produtos sempre primeiro */
  .produtos-lista {
    order: 1;
    max-width: 600px;
  }

  /* Resumo sempre depois */
  .resumo-compra {
    order: 2; 
    max-width: 600px;
  }
}

</style>
