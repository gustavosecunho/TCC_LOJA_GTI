<template>
  <div class="page-container">
    <main class="content">

      <h1 class="titulo">Pedidos em andamento</h1>

      <!-- FILTRO DE DATA -->
      <div class="filtro-data">
        Dia:
        <input type="date" v-model="dataSelecionada" @change="carregarPedidos" />
      </div>

      <h2 v-if="dataSelecionada" class="subtitulo">
        Pedidos do dia {{ dataFormatada }}
      </h2>

      <p v-if="pedidos.length === 0" class="sem-pedidos">
        📦 Nenhum pedido agendado para esta data.
      </p>

      <!-- LISTAGEM -->
      <div v-for="pedido in pedidos" :key="pedido.id" class="pedido-card">
        <h3>Pedido #{{ pedido.id }}</h3>

        <p><strong>Cliente:</strong> {{ pedido.cliente }}</p>

        <div class="itens">
          <p v-for="(item, index) in pedido.itens" :key="index">
            - {{ item.produto }}
            / Qtd: {{ item.quantidade }}
            / Total: R$ {{ formatar(item.total_item) }}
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
          
        <p v-if="pedido.entrega === 'entrega'" class="taxa-entrega">
            <strong>Taxa de entrega:</strong> R$ 5,00
          </p>
        <p>
        <strong>Total do pedido:</strong>
          R$ {{ formatar(totalComEntrega(pedido)) }}
        </p>


        <!-- TROCO -->
        <div v-if="pedido.pagamento === 'dinheiro'">
          <p><strong>Troco para:</strong> R$ {{ formatar(pedido.troco_para) }}</p>
          <p><strong>Troco de volta:</strong> R$ {{ formatar(trocoVoltaComEntrega(pedido)) }}</p>

        </div>

        <p>
          <strong>Status:</strong>
          <span v-if="pedido.status === 'pendente'">🟡 Pendente</span>
          <span v-if="pedido.status === 'finalizado'">🟢 Finalizado</span>
          <span v-if="pedido.status === 'cancelado'">🔴 Cancelado</span>
        </p>

        <div class="acoes">
          <button @click="mudarStatus(pedido.id, 'pendente')">Voltar Pendente</button>
          <button @click="mudarStatus(pedido.id, 'finalizado')">Finalizar</button>
          <button @click="mudarStatus(pedido.id, 'cancelado')">Cancelar</button>
        </div>
      </div>

    </main>
  </div>
</template>


<script setup>
import { ref, onMounted, computed } from 'vue'
import axios from 'axios'

const pedidos = ref([])
const dataSelecionada = ref(new Date().toISOString().slice(0, 10))

// 🔹 VALOR FIXO DA ENTREGA
const VALOR_ENTREGA = 5

async function carregarPedidos() {
  try {
    const resp = await axios.get('http://127.0.0.1:8000/api/pedidos', {
      params: { data: dataSelecionada.value }
    })

    pedidos.value = resp.data
  } catch (error) {
    console.error('Erro ao carregar pedidos:', error)
    pedidos.value = []
  }
}

async function mudarStatus(id, status) {
  const senhaAdmin = prompt("Digite a senha do administrador:")

  if (!senhaAdmin) {
    alert("Operação cancelada.")
    return
  }

  try {
    await axios.put(
      `http://127.0.0.1:8000/api/pedidos/${id}/status`,
      { status, senha: senhaAdmin }
    )

    alert("Status atualizado com sucesso!")

    if (status === 'finalizado') {
      try {
        await axios.post(
          `http://127.0.0.1:8000/api/registrar-venda/${id}`
        )

        const pedido = pedidos.value.find(p => p.id === id)

        let itensTexto = ''
        if (pedido && pedido.itens) {
          itensTexto = pedido.itens
            .map(item => `• ${item.produto} (Qtd: ${item.quantidade})`)
            .join('\n')
        }

        alert(
          `🟢 Venda registrada com sucesso!\n\n` +
          `📦 Itens registrados:\n${itensTexto}`
        )
      } catch (erroVenda) {
        alert(
          "⚠️ Pedido finalizado, mas ocorreu um erro ao registrar a venda."
        )
        console.error("Erro ao registrar venda:", erroVenda)
      }
    }

    carregarPedidos()

  } catch (error) {
    if (error.response?.status === 401) {
      alert("❌ Senha incorreta!")
    } else {
      alert("Erro ao atualizar status.")
    }
    console.error(error)
  }
}

// 🔹 TOTAL COM ENTREGA
function totalComEntrega(pedido) {
  let total = Number(pedido.total_pedido || 0)

  if (pedido.entrega === 'entrega') {
    total += VALOR_ENTREGA
  }

  return total
}

// 🔹 TROCO CONSIDERANDO ENTREGA
function trocoVoltaComEntrega(pedido) {
  if (!pedido.troco_para) return 0
  return pedido.troco_para - totalComEntrega(pedido)
}

function formatar(valor) {
  if (valor === null || valor === undefined) return '0,00'
  return Number(valor).toFixed(2).replace('.', ',')
}

const dataFormatada = computed(() => {
  if (!dataSelecionada.value) return ''
  const [ano, mes, dia] = dataSelecionada.value.split('-')
  const dataLocal = new Date(Number(ano), Number(mes) - 1, Number(dia))
  const opcoesData = { day: '2-digit', month: 'long', year: 'numeric' }
  const parteData = dataLocal.toLocaleDateString('pt-BR', opcoesData)
  const diaSemana = dataLocal.toLocaleDateString('pt-BR', { weekday: 'long' })
  return `${parteData}, ${diaSemana.charAt(0).toUpperCase() + diaSemana.slice(1)}`
})

onMounted(carregarPedidos)
</script>




<style scoped>
  .taxa-entrega {
  color: #2e7d32; /* verde */
  font-weight: bold;
}

.page-container {
  min-height: 100vh;
  display: flex;
  flex-direction: column;
  background: #f9f9f9;
}

.content {
  flex: 1;
  padding: 20px;
  padding-top: 84px;
  max-width: 900px;   /* mantém centralizado */
  margin: 0 auto;
  display: flex;
  flex-direction: column;
  gap: 15px;          /* espaçamento entre os cards */
}


.titulo {
  text-align: center;
  margin-bottom: 10px;
}

.subtitulo {
  text-align: center;
  margin-bottom: 20px;
  color: #555;
}

.filtro-data {
  display: flex;
  justify-content: center;
  margin: 20px 0;
}

.filtro-data input[type="date"] {
  padding: 0px 0px 0px 1px;
  border-radius: 0px; 
 
}

.filtro-data input {
  padding: 8px 12px;
  border-radius: 8px;
  border: 1px solid #ccc;
}

.pedido-card {
  border: 1px solid #ccc;
  border-radius: 8px;
  padding: 15px;
  margin-bottom: 20px;
  background: #fff;
  box-shadow: 0 2px 4px rgba(0,0,0,0.05);

  /* Ajustes para deixar o card mais comprido */
  width: 100%;         /* ocupa toda a largura do container */
  max-width: 700px;    /* largura máxima para não ficar gigante */
  margin: 10px auto;   /* centraliza horizontalmente */
}

.pedido-header h3 {
  margin: 0;
}

.acoes button {
  margin-right: 8px;
}

.sem-pedidos {
  text-align: center;
  margin-top: 20px;
  font-style: italic;
  color: #666;
}

.itens ul {
  margin: 5px 0;
  padding-left: 20px;
}

.itens li {
  margin-bottom: 4px;
}

.acoes button {
  margin-right: 10px;
  padding: 6px 12px;
  border-radius: 5px;
  border: none;
  cursor: pointer;
}

.acoes button:hover {
  opacity: 0.9;
}

.acoes button:nth-child(1) { background: #f0ad4e; color: #fff; }
.acoes button:nth-child(2) { background: #5cb85c; color: #fff; }
.acoes button:nth-child(3) { background: #d9534f; color: #fff; }
</style>
