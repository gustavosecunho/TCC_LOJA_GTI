<template>
  <div class="confirmar-page">
    <div class="card-confirmar">
      <h2>Finalizar Compra</h2>

      <!-- LISTA DO CARRINHO -->
      <div class="secao">
        <h3>Seus Produtos</h3>

        <div v-if="loading">Carregando carrinho...</div>

        <div v-else-if="carrinho.length === 0">
          <p>Seu carrinho está vazio.</p>
        </div>

        <div v-else class="lista-simples">
          <div v-for="item in carrinho" :key="item.id" class="linha-item">

            <div class="info-esquerda">
              <p><strong>{{ item.produto?.nome ?? 'Produto' }}</strong></p>
              <p>Qtd: {{ item.quantidade }}</p>
              <p>Preço: R$ {{ Number(item.produto?.preco ?? 0).toFixed(2) }}</p>
              <p>Total:
                <strong>R$ {{ (Number(item.produto?.preco ?? 0) * item.quantidade).toFixed(2) }}</strong>
              </p>
            </div>

            <img
              v-if="item.produto?.imagem"
              :src="item.produto.imagem"
              alt="Imagem do produto"
              class="img-produto"
            />

          </div>

          <h3 class="total-geral">
            Total Geral: R$ {{ totalFinal.toFixed(2) }}
          </h3>
          <p
            v-if="opcaoEntrega === 'entrega'"
            class="frete-total"
          >
            Frete: R$ {{ valorFrete.toFixed(2) }}
          </p>


        </div>
      </div>

      <!-- ENTREGA / RETIRADA -->
      <div class="secao">
        <h3>Opção de Entrega</h3>

        <label>
          <input type="radio" value="loja" v-model="opcaoEntrega" />
          Retirar na loja
        </label>

        <label>
          <input type="radio" value="entrega" v-model="opcaoEntrega" />
          Entrega no Endereço
        </label>

        <div v-if="opcaoEntrega === 'entrega'" class="enderecos">
        <h4>Digite o endereço de entrega:</h4>

        <p class="frete-info">
          Valor do Frete: R$ {{ valorFrete.toFixed(2) }}
        </p>

        <input
          type="text"
          v-model="enderecoDigitado"
          placeholder="Ex: Rua das Flores, 123, Muriaé"
          class="input-endereco"
        />
      </div>
    </div>


      <!-- PAGAMENTO -->
      <div class="secao">
        <h3>Forma de Pagamento</h3>

        <label><input type="radio" value="cartao" v-model="formaPagamento" /> Cartão</label>
        <label><input type="radio" value="dinheiro" v-model="formaPagamento" /> Dinheiro</label>
        <label><input type="radio" value="pix" v-model="formaPagamento" /> Pix</label>

        <div v-if="formaPagamento === 'dinheiro'" class="troco">
          <label>Troco para quanto?</label>
          <input type="number" v-model.number="valorTroco" placeholder="Ex: 100.00" />
        </div>
      </div>

      <!-- BOTÃO -->
      <div class="acao-final">
        <button @click="finalizarCompra" class="btn-finalizar">Finalizar Compra</button>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted, computed } from "vue";
import axios from "axios";
import { useRouter } from "vue-router";

const router = useRouter();

// Usar mesma chave que você usou no carrinho: "user"
const userStorage = JSON.parse(localStorage.getItem("user") || localStorage.getItem("usuario") || "null");
const usuario_id = userStorage?.id ?? null;

const carrinho = ref([]);
const totalProdutos = ref(0);

const totalFinal = computed(() => {
  return opcaoEntrega.value === "entrega"
    ? totalProdutos.value + valorFrete.value
    : totalProdutos.value;
});

const loading = ref(false);
const valorFrete = ref(5.00);


// ENTREGA
const opcaoEntrega = ref("loja");
const enderecoDigitado = ref(""); // Campo de endereço editável

// PAGAMENTO
const formaPagamento = ref(null);
const valorTroco = ref(null);

// Carrega carrinho e calcula total
async function carregarCarrinho() {
  if (!usuario_id) {
    console.warn("Usuário não encontrado no localStorage (key 'user' ou 'usuario').");
    carrinho.value = [];
    totalProdutos.value = 0;;
    return;
  }

  try {
    loading.value = true;
    const resp = await axios.get(`http://127.0.0.1:8000/api/carrinho/${usuario_id}`);
    console.log("RESP CARRINHO:", resp.data);

    // Adapta conforme o formato que sua API retornar
    const itens = resp.data.itens ?? resp.data.carrinho?.itens ?? [];

    // garante estrutura mínima e evita quebrar o template
    carrinho.value = itens.map(i => ({
      id: i.id ?? i.carrinho_item_id ?? Math.random(),
      quantidade: i.quantidade ?? i.qtd ?? 1,
      produto: i.produto ?? (i.produto_relacao ? i.produto_relacao : null)
    }));

    totalProdutos.value = carrinho.value.reduce((soma, item) => {
  const preco = Number(item.produto?.preco ?? 0);
  return soma + preco * Number(item.quantidade ?? 0);
}, 0);


  } catch (err) {
    console.error("Erro ao buscar carrinho:", err.response?.data ?? err);
    carrinho.value = [];
    totalProdutos.value = 0;;
  } finally {
    loading.value = false;
  }
}

onMounted(() => {
  carregarCarrinho();
});

async function finalizarCompra() {
  if (!usuario_id) {
    alert("Erro: usuário não está logado.");
    return;
  }

  if (carrinho.value.length === 0) {
    alert("Carrinho vazio.");
    return;
  }

  if (opcaoEntrega.value === "entrega" && !enderecoDigitado.value) {
    alert("Digite um endereço para entrega.");
    return;
  }

  if (!formaPagamento.value) {
    alert("Selecione a forma de pagamento.");
    return;
  }

 const payload = {
  usuario_id,
  entrega: opcaoEntrega.value,
  endereco: opcaoEntrega.value === "entrega" ? enderecoDigitado.value : null,
  pagamento: formaPagamento.value,
  troco_para:formaPagamento.value === "dinheiro"
    ? Number(valorTroco.value ?? 0)
    : null,
  frete: opcaoEntrega.value === "entrega" ? valorFrete.value : 0,
  total: totalFinal.value,
  itens: carrinho.value.map(item => ({
    produto_id: item.produto.id,
    nome_produto: item.produto.nome,
    quantidade: item.quantidade,
    preco_unitario: Number(item.produto.preco)
  }))
};

  try {
    await axios.post(
      "http://127.0.0.1:8000/api/pedidos/finalizar",
      payload
    );

    alert("✅ Pedido realizado com sucesso!");

    // limpar carrinho (front)
    carrinho.value = [];
    totalProdutos.value = 0;;

    // redirecionar para Meus Pedidos
    router.push("/meusPedidos");

  } catch (err) {
    console.error("Erro ao finalizar pedido:", err.response?.data ?? err);
    alert("Erro ao finalizar o pedido.");
  }
}
</script>

<style scoped>
.lista-simples { 
  display: flex;
  flex-direction: column;
  gap: 12px;
  margin-bottom: 10px; 
}
.linha-item {
  display: flex;
  justify-content: space-between;
  align-items: center;
  gap: 15px;
  background: #f7f7f7;
  padding: 10px;
  border-radius: 6px;
  border: 1px solid #ddd;
}

.info-esquerda {
  display: flex;
  flex-direction: column;
  gap: 4px;
}

.img-produto {
  width: 70px;
  height: 70px;
  object-fit: cover;
  border-radius: 8px;
  border: 1px solid #ccc;
}

.frete-info {
  font-size: 14px;
  color: #777;
  margin: 6px 0 10px;
}

.frete-total {
  margin-top: 0px;
  text-align: right;
  font-size: 14px;
  color: #28a745; /* verde */
}


.total-geral { 
  margin-top: 10px;
  text-align: right;
  font-size: 18px;
  font-weight: bold; 
}

.confirmar-page {
  display: flex;
  justify-content: center;
  align-items: center;
  min-height: 100vh;
  background: #f5f5f5;
  padding: 20px;
}

.card-confirmar {
  background: white;
  padding: 30px;
  border-radius: 12px;
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
  max-width: 500px;
  width: 100%;
}

.secao {
  margin-bottom: 20px;
}

.btn-finalizar {
  padding: 12px 20px;
  border: none;
  border-radius: 6px;
  background: #007bff;
  color: white;
  font-size: 16px;
  cursor: pointer;
  width: 100%;
}

.btn-finalizar:hover {
  background: #0056b3;
}

.input-endereco {
  width: 100%;
  padding: 10px;
  margin-top: 10px;
  border-radius: 6px;
  border: 1px solid #ccc;
  font-size: 16px;
}
</style>
