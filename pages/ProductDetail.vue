<template>
  <div class="produto-detalhes-page">
    <!-- ✅ Verifica se o produto já foi carregado -->
    <div v-if="produto">
      <!-- Faixa central (componente reutilizável) -->
      <FaixaCentral>
        <!-- Container principal: imagem + informações -->
        <div class="produto-container">
          <!-- Coluna esquerda: foto do produto -->
          <div class="produto-foto">
            <img :src="produto.imagem" :alt="produto.nome" />
          </div>

          <!-- Coluna direita: informações -->
          <div class="produto-info">
            <h1>{{ produto.nome }}</h1>

            <!-- Preço -->
            <p class="preco">
              Preço unitário: R$ {{ produto.preco?.toFixed(2) }}
            </p>

            <!-- Quantidade -->
            <div class="quantidade">
              <label for="qtd">Quantidade:</label>
              <input
                type="number"
                id="qtd"
                v-model.number="quantidade"
                min="1"
              />
            </div>

            <!-- Total -->
            <p class="total">Total: R$ {{ total.toFixed(2) }}</p>

            <!-- Opções (cor, sabor, tipo, etc.) -->
            <div v-if="produto.opcoes?.length" class="opcoes">
              <label for="opcao">Opções:</label>
              <select id="opcao" v-model="opcaoSelecionada">
                <option v-for="opcao in produto.opcoes" :key="opcao">
                  {{ opcao }}
                </option>
              </select>
            </div>

            <!-- Botão de compra -->
            <button class="btn-comprar" @click="comprarProduto">
              🛒 Adicionar
            </button>
          </div>
        </div>

        <!-- Descrição: abaixo do bloco principal -->
        <div class="descricao">
          <h3>Descrição</h3>
          <p>{{ produto.descricao }}</p>
        </div>
      </FaixaCentral>
    </div>

    <!-- 🕑 Enquanto o produto é carregado -->
    <div v-else class="carregando">
      <p>Carregando produto ou não encontrado...</p>
    </div>
  </div>
</template>

<script setup>
// 📦 Importações necessárias
import { ref, computed, onMounted } from "vue";
import { useRoute } from "vue-router";
import axios from "axios";
import FaixaCentral from "../components/FaixaCentral.vue"; // Componente da faixa central

// ⚙️ Refs e variáveis reativas
const route = useRoute();
const produto = ref(null);
const quantidade = ref(1);
const opcaoSelecionada = ref("");

// 🧮 Cálculo dinâmico do total (reativo)
const total = computed(() =>
  produto.value ? produto.value.preco * quantidade.value : 0
);

// 🔄 Busca o produto ao montar o componente
onMounted(async () => {
  const id = route.params.id;
  try {
    const response = await axios.get(`http://127.0.0.1:8000/api/produtos/${id}`);
    console.log("✅ Produto carregado:", response.data);

    produto.value = response.data;

    // Converte opções de string JSON para array (se necessário)
    if (typeof produto.value.opcoes === "string") {
      try {
        produto.value.opcoes = JSON.parse(produto.value.opcoes);
      } catch {
        produto.value.opcoes = [];
      }
    }

    // Define a primeira opção como padrão (se existir)
    opcaoSelecionada.value = produto.value.opcoes?.[0] || "";
  } catch (error) {
    console.error("❌ Erro ao carregar produto:", error);
  }
});

async function comprarProduto() {
  if (!produto.value) return;

  // 🔍 Pegando o ID correto do usuário logado
  const userData = JSON.parse(localStorage.getItem("user"));
  const usuarioId = userData?.id;

  if (!usuarioId) {
    alert("⚠️ Faça login antes de adicionar ao carrinho.");
    return;
  }

  try {
    await axios.post("http://127.0.0.1:8000/api/carrinho/adicionar", {
      usuario_id: usuarioId,
      produto_id: produto.value.id,
      quantidade: quantidade.value,
    });

    alert(`✅ ${produto.value.nome} foi adicionado ao carrinho!`);
  } catch (error) {
    console.error("Erro ao adicionar ao carrinho:", error);
    alert("❌ Falha ao adicionar ao carrinho!");
  }
}
</script>

<style scoped>
/* 🌿 Estilos gerais da página */
.produto-detalhes-page {
  background: #f5f5f5;
  min-height: 100vh;
  display: flex;
  justify-content: center;
}

/* 🧱 Container principal */
.produto-container {
  display: flex;
  gap: 40px;
  flex-wrap: wrap;
  align-items: stretch;
  flex: 1;
}

/* 📸 Imagem do produto */
.produto-foto {
  flex: 1 1 560px;
  display: flex;
  justify-content: center;
  align-items: center;
}

.produto-foto img {
  width: 100%;
  max-width: 560px;
  height: 540px;
  object-fit: cover;
  border-radius: 10px;
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
}

/* 📋 Informações do produto */
.produto-info {
  flex: 1 1 560px;
  display: flex;
  flex-direction: column;
  gap: 20px;
  justify-content: space-between;
  padding: 20px 0;
}

.produto-info h1 {
  margin: 0;
  font-size: 32px;
}

/* 💰 Preço e total */
.preco,
.total {
  font-size: 20px;
  font-weight: bold;
  color: #007bff;
}

/* 🔢 Campo de quantidade */
.quantidade input {
  width: 80px;
  padding: 5px;
  border-radius: 5px;
  border: 1px solid #ccc;
}

/* 🎨 Seletor de opções */
.opcoes select {
  padding: 5px;
  border-radius: 5px;
  border: 1px solid #ccc;
}

/* 🛍️ Botão de compra */
.btn-comprar {
  padding: 12px 20px;
  background: #007bff;
  color: white;
  border: none;
  border-radius: 8px;
  cursor: pointer;
  font-weight: bold;
  width: 200px;
  transition: background 0.3s;
}

.btn-comprar:hover {
  background: #0056b3;
}

/* 📝 Descrição abaixo */
.descricao {
  margin-top: 30px;
  background: white;
  padding: 20px;
  border-radius: 8px;
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
}
.descricao h3 {
  margin-bottom: 10px;
}

/* ⏳ Estado de carregamento */
.carregando {
  text-align: center;
  padding: 80px;
  font-size: 18px;
  color: #666;
}
</style>
