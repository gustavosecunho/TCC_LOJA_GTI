<template>
  <div class="page-container">
    <main class="content">

      <h1 class="titulo">📜 Histórico de Pedidos</h1>

      <p v-if="pedidos.length === 0" class="sem-pedidos">
        Você ainda não realizou pedidos.
      </p>

      <div v-for="pedido in pedidos" :key="pedido.id" class="pedido-card">
        <h3>Pedido #{{ pedido.id }}</h3>

        <div class="itens">
          <p v-for="item in pedido.itens" :key="item.produto">
            - {{ item.produto }} /
            Qtd: {{ item.quantidade }} /
            Total: R$ {{ formatar(item.total_item) }}
          </p>
        </div>

        <p>
          <strong>Entrega:</strong>
          {{ pedido.entrega === 'loja' ? 'Retirar na loja' : 'Entrega' }}
        </p>

        <p v-if="pedido.entrega === 'entrega'">
          <strong>Endereço:</strong> {{ pedido.endereco }}
        </p>

        <p><strong>Pagamento:</strong> {{ pedido.pagamento }}</p>

        <p>
  <strong>Total do pedido:</strong>
  R$ {{ formatar(totalComEntrega(pedido)) }}
</p>

<p v-if="pedido.entrega === 'entrega'" class="taxa-entrega" >
  <strong>Taxa de entrega:</strong> R$ 5,00
</p>

        <!-- TROCO -->
        <div v-if="pedido.pagamento === 'dinheiro' && pedido.troco_para">
  <p>
    <strong>Troco para:</strong>
    R$ {{ formatar(pedido.troco_para) }}
  </p>
  <p>
    <strong>Troco de volta:</strong>
    R$ {{ formatar(trocoVoltaComEntrega(pedido)) }}
  </p>
</div>


        <p>
          <strong>Status:</strong>
          <span v-if="pedido.status === 'pendente'">🟡 Pendente</span>
          <span v-if="pedido.status === 'finalizado'">🟢 Finalizado</span>
          <span v-if="pedido.status === 'cancelado'">🔴 Cancelado</span>
        </p>
      </div>

    </main>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import axios from 'axios'

// usuário salvo no login
const user = JSON.parse(localStorage.getItem('user') || 'null')
const usuarioId = user?.id

const pedidos = ref([])

function formatar(valor) {
  return Number(valor).toFixed(2).replace('.', ',')
}

// ✅ TOTAL COM ENTREGA
function totalComEntrega(pedido) {
  let total = Number(pedido.total_pedido || 0)

  if (pedido.entrega === 'entrega') {
    total += 5
  }

  return total
}

// ✅ TROCO CORRETO COM ENTREGA
function trocoVoltaComEntrega(pedido) {
  if (!pedido.troco_para) return 0
  return pedido.troco_para - totalComEntrega(pedido)
}

async function carregarMeusPedidos() {
  if (!usuarioId) return

  try {
    const resp = await axios.get(
      `http://127.0.0.1:8000/api/meus-pedidos/${usuarioId}`
    )
    pedidos.value = resp.data
  } catch (err) {
    console.error('Erro ao carregar pedidos:', err)
  }
}

onMounted(carregarMeusPedidos)
</script>


<style scoped>
   .taxa-entrega {
  color: #2e7d32; /* verde */
  font-weight: bold;
}
.page-container {
  min-height: 100vh;
  background: #f9f9f9;
}

.content {
  padding: 90px 20px 20px;
  max-width: 800px;
  margin: auto;
}

.titulo {
  text-align: center;
  margin-bottom: 20px;
}

.pedido-card {
  background: #fff;
  border-radius: 8px;
  padding: 15px;
  margin-bottom: 15px;
  box-shadow: 0 2px 4px rgba(0,0,0,.05);
}

.sem-pedidos {
  text-align: center;
  color: #666;
}
</style>

