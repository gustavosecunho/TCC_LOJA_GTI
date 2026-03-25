<template>
  <div class="vendas-page">
    <h1>Controle de Vendas</h1>

<!--<button class="btn-admin" style="background:#b02a37" @click="recalcularBanco"> 🔄 Recalcular Totais</button>-->

    <!-- Botões Admin -->
    <div class="admin-actions">
      <button class="btn-admin" @click="abrirModal('adicionar')">➕ Adicionar</button>
      <button class="btn-admin" @click="abrirModal('atualizar')">✏️ Atualizar</button>
      <button class="btn-admin" @click="abrirModal('deletar')">🗑️ Deletar</button>
    </div>

    <!-- ======================= -->
    <!--  MODAL ADICIONAR VENDA  -->
    <!-- ======================= -->
    <div v-if="modalAberta==='adicionar'" class="modal-overlay">
      <div class="modal">
        <h2>Adicionar Venda</h2>

        <div class="form-group"><label>Código Item</label><input v-model.number="novaVenda.codigoItem" type="number" /></div>
        <div class="form-group"><label>Nome</label><input v-model="novaVenda.nome" type="text" /></div>

        <div class="form-group">
          <label>Pagamento</label>
          <select v-model="novaVenda.pagamento">
            <option disabled value="">Selecione</option>
            <option>Dinheiro</option>
            <option>Pix</option>
            <option>Crédito</option>
            <option>Débito</option>
          </select>
        </div>

        <div class="form-group"><label>Quantidade</label><input v-model.number="novaVenda.quantidade" type="number" min="1" /></div>
        
        <div class="form-group">
          <label>Valor Unitário (R$)</label>
          <input v-model.number="novaVenda.valor_unit" type="number" step="0.01" />
        </div>

        <div class="form-group">
            <label>Valor Total (R$)</label>
            <input :value="formatMoney(novaVenda.quantidade * (novaVenda.valor_unit || 0))" disabled />
        </div>

        <div class="modal-buttons">
          <button class="btn-salvar" @click="adicionarVenda">Adicionar</button>
          <button class="btn-cancelar" @click="fecharModal">Cancelar</button>
        </div>
      </div>
    </div>

    <!-- ======================= -->
<!--  MODAL ATUALIZAR VENDA  -->
<!-- ======================= -->
<div v-if="modalAberta === 'atualizar'" class="modal-overlay">
  <div class="modal">
    <h2>Atualizar Venda</h2>

    <!-- 🔎 BUSCA POR ID -->
    <div class="form-group">
      <label>Buscar venda por ID</label>
      <input v-model.number="atualizarVendaId" type="number" />
    </div>

    <div class="modal-buttons">
      <button class="btn-salvar" @click="buscarVendaParaAtualizar">
        Buscar
      </button>
      <button class="btn-cancelar" @click="fecharModal">
        Cancelar
      </button>
    </div>

    <!-- ✏️ FORMULÁRIO (SÓ APÓS BUSCAR) -->
    <div v-if="vendaSelecionada.id">
      <div class="form-group">
        <label>Código Item</label>
        <input v-model.number="vendaSelecionada.codigoItem" type="number" />
      </div>

      <div class="form-group">
        <label>Nome</label>
        <input v-model="vendaSelecionada.nome" type="text" />
      </div>

      <div class="form-group">
        <label>Pagamento</label>
        <select v-model="vendaSelecionada.pagamento">
          <option>Dinheiro</option>
          <option>Pix</option>
          <option>Crédito</option>
          <option>Débito</option>
        </select>
      </div>

      <div class="form-group">
        <label>Quantidade</label>
        <input
          v-model.number="vendaSelecionada.quantidade"
          type="number"
          min="1"
        />
      </div>

      <div class="form-group">
        <label>Valor Unitário</label>
        <input
          v-model.number="vendaSelecionada.valor_unit"
          type="number"
          step="0.01"
        />
      </div>

      <div class="form-group">
        <label>Valor Total</label>
        <input
          :value="formatMoney(
            vendaSelecionada.quantidade *
            (vendaSelecionada.valor_unit || 0)
          )"
          disabled
        />
      </div>

      <div class="form-group">
        <label>Data</label>
        <input v-model="vendaSelecionada.data" type="date" />
      </div>

      <div class="form-group">
          <label>Senha do Administrador</label>
          <input
          v-model="senhaAdmin"
          type="password"
          placeholder="Digite a senha"
        />
      </div>


      <div class="modal-buttons">
        <button class="btn-salvar" @click="atualizarVenda">
          Atualizar
        </button>
        <button class="btn-cancelar" @click="fecharModal">
          Cancelar
        </button>
      </div>
    </div>
  </div>
</div>


    <!-- =================== -->
    <!--  MODAL DELETAR      -->
    <!-- =================== -->
    <div v-if="modalAberta==='deletar'" class="modal-overlay">
      <div class="modal">
        <h2>Deletar Venda</h2>
        <div class="form-group">
        <label>ID da Venda</label>
          <input
            v-model.number="vendaSelecionada.id"
              type="number"
                placeholder="Digite o ID da venda"
                  />
        </div>
        <p v-if="vendaSelecionada.nome">
          <strong>Venda selecionada:</strong> {{ vendaSelecionada.nome }}
        </p>

        <div class="form-group">
          <label>Senha do Administrador</label>
            <input
              v-model="senhaAdmin"
                type="password"
                  placeholder="Digite a senha"
              />
        </div>

        <div class="modal-buttons">
          <button class="btn-salvar" @click="deletarVenda">Deletar</button>
          <button class="btn-cancelar" @click="fecharModal">Cancelar</button>
        </div>
      </div>
    </div>

    <!-- =================== -->
    <!--       FILTROS       -->
    <!-- =================== -->
    <div class="filtros">
      <label>Ver:
        <select v-model="tipoFiltro">
          <option value="dia">Dia</option>
          <option value="mes">Mês</option>
          <option value="ano">Ano</option>
        </select>
      </label>

      <label v-if="tipoFiltro==='dia'">
        Dia:
        <input type="date" v-model="dataSelecionada" />
      </label>

      <label v-if="tipoFiltro==='mes'">
        Mês:
        <input type="month" v-model="mesSelecionado" />
      </label>

      <label v-if="tipoFiltro==='ano'">
        Ano:
        <input type="number" v-model.number="anoSelecionado" min="2025" max="2100" />
      </label>
    </div>

    <!-- Total -->
    <div class="total-periodo">
      <strong>Total: R$ {{ totalPeriodo.toFixed(2) }}</strong>
    </div>

    <!-- =================== -->
    <!--       FILTRO DIA    -->
    <!-- =================== -->
    <div v-if="tipoFiltro==='dia'">
      <h2 class="titulo-periodo">Dia: {{ dataSelecionada }}</h2>

      <table class="tabela-vendas">
        <thead>
          <tr><th>ID</th><th>Código Item</th><th>Nome</th><th>Pagamento</th><th>Qtd</th><th>Valor Unitario</th><th>Valor Total</th></tr>
        </thead>
        <tbody>
          <tr v-for="v in vendasFiltradas" :key="v.id">
            <td>{{ v.id }}</td>
            <td>{{ v.codigoItem }}</td>
            <td>{{ v.nome }}</td>
            <td>{{ v.pagamento }}</td>
            <td>{{ v.quantidade }}</td>
            <td>{{ formatMoney(v.valor_unit) }}</td>
            <td>{{ formatMoney(v.valor_total) }}</td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- =================== -->
    <!--       FILTRO MES    -->
    <!-- =================== -->
    <div v-if="tipoFiltro==='mes'">
      <h2 class="titulo-periodo">Mês: {{ mesSelecionado }}</h2>

      <div v-for="(dia, index) in vendasAgrupadasPorDia" :key="index" class="card-dia">
        <h3 class="subtitulo-dia">{{ index }}</h3>

        <table class="tabela-vendas">
          <thead>
            <tr><th>ID</th><th>Código</th><th>Nome</th><th>Pagamento</th><th>Qtd</th><th>Valor Unitario</th><th>Valor Total</th></tr>
          </thead>
          <tbody>
            <tr v-for="v in dia" :key="v.id">
              <td>{{ v.id }}</td>
              <td>{{ v.codigoItem }}</td>
              <td>{{ v.nome }}</td>
              <td>{{ v.pagamento }}</td>
              <td>{{ v.quantidade }}</td>
              <td>{{ formatMoney(v.valor_unit) }}</td>
              <td>{{formatMoney(v.valor_total)}}</td>
            </tr>
          </tbody>
        </table>

        <p class="total-dia"><strong>Total do dia: R$ {{ formatMoney(totalPorDia[index]) }}</strong></p>
      </div>
    </div>

    <!-- =================== -->
    <!--       FILTRO ANO    -->
    <!-- =================== -->
    <div v-if="tipoFiltro==='ano'">
      <h2 class="titulo-periodo">Ano: {{ anoSelecionado }}</h2>

      <div v-for="(daysArray, monthKey) in vendasPorAnoPorMes" :key="monthKey" class="card-dia">
        <h3 class="subtitulo-mes">{{ monthNameFromKey(monthKey) }} / {{ anoSelecionado }}</h3>

        <table class="tabela-vendas">
          <thead>
            <tr>
              <th>Nº</th>
              <th>Nome do Dia</th>
              <th>Data</th>
              <th>Qtd Itens</th>
              <th>Total (R$)</th>
            </tr>
          </thead>

          <tbody>
            <tr v-for="(dayRow, idx) in daysArray" :key="dayRow.dateKey">
              <td>{{ idx + 1 }}</td>
              <td>{{ dayRow.nomeDoDia }}</td>
              <td>{{ dayRow.dataFormat }}</td>
              <td>{{ dayRow.qtdItens }}</td>
              <td>{{ formatMoney(dayRow.totalValor) }}</td>
            </tr>
          </tbody>
        </table>

        <p class="total-dia"><strong>Total do mês: R$ {{ formatMoney(totalMesAno[monthKey] || 0) }}</strong></p>
      </div>

      <p style="text-align:right; margin-top:12px; font-weight:bold;">
        Total do Ano: R$ {{ formatMoney(totalAno) }}
      </p>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, watch } from "vue";
import axios from "axios";

const senhaAdmin = ref("");


/* ============================
    PARSE ROBUSTO DE DATA - MELHORADO
============================ */
function parseToDate(value) {
    if (!value && value !== 0) return null;

    let s = String(value).trim();
    if (!s) return null;

    // Se for formato YYYY-MM-DD HH:MM:SS (como do MySQL ou Laravel),
    // Adiciona 'T' e 'Z' para forçar o JS a interpretar como UTC, ou
    // apenas 'T' e não 'Z' para ele interpretar como local
    if (/^\d{4}-\d{2}-\d{2} \d{2}:\d{2}:\d{2}$/.test(s))
        s = s.replace(" ", "T");
    
    // Se for formato YYYY-MM-DD, adiciona um horário fixo local
    if (/^\d{4}-\d{2}-\d{2}$/.test(s))
        s += "T12:00:00"; // Assume meio-dia para evitar deslocamento para o dia anterior

    // Outras conversões...
    if (s.includes("/") && /^\d{4}\/\d{2}\/\d{2}/.test(s))
        s = s.replace(/\//g, "-");

    if (/^\d{8}$/.test(s))
        s = `${s.slice(0,4)}-${s.slice(4,6)}-${s.slice(6,8)}T12:00:00`; // Com horário fixo

    const d = new Date(s);
    if (!isNaN(d)) return d;

    return null;
}

function zeroPad(n) { return String(n).padStart(2, "0"); }
function monthNameFromKey(key) {
  const [year, m] = key.split("-");
  return new Date(year, Number(m) - 1, 1).toLocaleString("pt-BR", { month: "long" });
}
function formatMoney(v) { return Number(v || 0).toFixed(2); }

/* ============================
   ESTADOS REATIVOS
============================ */
const vendas = ref([]);

const modalAberta = ref(null);
const tipoFiltro = ref("dia");

const dataSelecionada = ref(new Date().toISOString().substring(0, 10));
const mesSelecionado = ref(new Date().toISOString().substring(0, 7));
const anoSelecionado = ref(new Date().getFullYear());

const novaVenda = ref({
  codigoItem: null,
  nome: "",
  pagamento: "",
  quantidade: 1,
  valor_unit: null,
  valor_total: 0,
  data: new Date().toISOString().substr(0, 10),
});

const atualizarVendaId = ref(null);

const vendaSelecionada = ref({
  id: null,
  codigoItem: null,
  nome: "",
  pagamento: "",
  quantidade: 1,
  valor_unit: null,
  valor_total: 0,
  data: "",
});


/* ============================
   MODAIS
============================ */
function abrirModal(t) { modalAberta.value = t }
function fecharModal() { modalAberta.value = null;senhaAdmin.value = ""; }

/* ============================
   CARREGAR VENDAS
============================ */
async function carregarVendas() {
  try {
    const resp = await axios.get("http://127.0.0.1:8000/api/vendas");
    vendas.value = Array.isArray(resp.data) ? resp.data : [];
  } catch (e) {
    vendas.value = [];
  }
}
onMounted(carregarVendas);

/* ============================
   CRUD
============================ */
async function adicionarVenda() {
  if (
    !novaVenda.value.codigoItem ||
    !novaVenda.value.nome ||
    !novaVenda.value.pagamento ||
    !novaVenda.value.quantidade ||
    novaVenda.value.valor_unit === null
  ) {
    return alert("Preencha todos os campos!");
  }

  // 🔥 CÁLCULO AUTOMÁTICO
  novaVenda.value.valor_total =
    novaVenda.value.quantidade * novaVenda.value.valor_unit;

  await axios.post("http://127.0.0.1:8000/api/vendas", novaVenda.value);

  await carregarVendas();
  alert("Venda adicionada!");

  novaVenda.value = {
    codigoItem: null,
    nome: "",
    pagamento: "",
    quantidade: 1,
    valor_unit: null,
    valor_total: 0,
    data: new Date().toISOString().substr(0, 10),
  };

  fecharModal();
}

async function atualizarVenda() {
  if (!senhaAdmin.value) {
    return alert("Senha do administrador obrigatória!");
  }

  if (!confirm(
    `✅ Venda atualizada com sucesso!

      🆔 ID: ${vendaSelecionada.value.id}
      📦 Produto: ${vendaSelecionada.value.nome}
      🔢 Quantidade: ${vendaSelecionada.value.quantidade}
      💰 Total: R$ ${formatMoney(vendaSelecionada.value.valor_total)}
    `
  )) return;

  vendaSelecionada.value.valor_total =
    vendaSelecionada.value.quantidade *
    (vendaSelecionada.value.valor_unit || 0);

  await axios.put(
    `http://127.0.0.1:8000/api/vendas/${vendaSelecionada.value.id}`,
    {
      ...vendaSelecionada.value,
      senha_admin: senhaAdmin.value
    }
  );

  await carregarVendas();
  fecharModal();
}



async function deletarVenda() {
  if (!senhaAdmin.value) {
    return alert("Senha do administrador obrigatória!");
  }

  if (!vendaSelecionada.value.id) {
    return alert("Informe o ID da venda");
  }

  // 🔎 Busca a venda já carregada (igual atualizar)
  const venda = vendas.value.find(
    v => v.id === vendaSelecionada.value.id
  );

  if (!venda) {
    return alert("Venda não encontrada");
  }

  if (!confirm(
`⚠️ Deseja realmente excluir esta venda?

🆔 ID: ${venda.id}
📦 Produto: ${venda.nome}
🔢 Quantidade: ${venda.quantidade}
💰 Total: R$ ${formatMoney(venda.valor_total)}
`
  )) return;

  try {
    await axios.delete(
      `http://127.0.0.1:8000/api/vendas/${venda.id}`,
      {
        data: { senha_admin: senhaAdmin.value }
      }
    );

    alert(
`🗑️ Venda excluída com sucesso!

📦 Produto: ${venda.nome}
🔢 Quantidade: ${venda.quantidade}
💰 Total: R$ ${formatMoney(venda.valor_total)}
`
    );

    await carregarVendas();
    fecharModal();

  } catch (error) {
    console.error(error);
    alert("❌ Erro ao excluir a venda");
  }
}






/* ============================
   FILTRO DIA
============================ */
const vendasFiltradas = computed(() =>
  vendas.value.filter((v) => {
    const d = parseToDate(v.data);
    if (!d) return false;
    const ymd = `${d.getFullYear()}-${zeroPad(d.getMonth()+1)}-${zeroPad(d.getDate())}`;
    return ymd === dataSelecionada.value;
  })
);

/* ============================
   FILTRO MÊS
============================ */
const vendasAgrupadasPorDia = computed(() => {
  const grupos = {};

  vendas.value.forEach((v) => {
    const d = parseToDate(v.data);
    if (!d) return;

    const monthKey = `${d.getFullYear()}-${zeroPad(d.getMonth()+1)}`;
    if (monthKey !== mesSelecionado.value) return;

    const ymd = `${d.getFullYear()}-${zeroPad(d.getMonth()+1)}-${zeroPad(d.getDate())}`;
    if (!grupos[ymd]) grupos[ymd] = [];
    grupos[ymd].push(v);
  });

  return Object.keys(grupos).sort().reduce((acc, k) => {
    acc[k] = grupos[k];
    return acc;
  }, {});
});

const totalPorDia = computed(() => {
  const map = {};
  Object.entries(vendasAgrupadasPorDia.value).forEach(([dia, arr]) => {
    map[dia] = arr.reduce((s, it) => s + Number(it.valor_total || 0), 0);
  });
  return map;
});

/* ============================
   FILTRO ANO
============================ */
const vendasPorAnoPorMes = computed(() => {
  const mapa = {};

  vendas.value.forEach((v) => {
    const d = parseToDate(v.data);
    if (!d) return;
    if (d.getFullYear() !== Number(anoSelecionado.value)) return;

    const monthKey = `${d.getFullYear()}-${zeroPad(d.getMonth()+1)}`;
    const dateKey  = `${d.getFullYear()}-${zeroPad(d.getMonth()+1)}-${zeroPad(d.getDate())}`;

    if (!mapa[monthKey]) mapa[monthKey] = {};
    if (!mapa[monthKey][dateKey]) mapa[monthKey][dateKey] = { totalValor: 0, qtdItens: 0 };

    mapa[monthKey][dateKey].totalValor += Number(v.valor_total || 0);
    mapa[monthKey][dateKey].qtdItens  += Number(v.quantidade || 0);
  });

  const final = {};

  Object.keys(mapa).sort().forEach(month => {
    const diasOrdenados = Object.keys(mapa[month]).sort().map(dateKey => {
      const d = parseToDate(dateKey);

      return {
        dateKey,
        totalValor: mapa[month][dateKey].totalValor,
        qtdItens: mapa[month][dateKey].qtdItens,
        nomeDoDia: d.toLocaleString("pt-BR", { weekday: "long" }),
        dataFormat: d.toLocaleDateString("pt-BR")
      };
    });

    final[month] = diasOrdenados;
  });

  return final;
});

const totalMesAno = computed(() => {
  const map = {};
  Object.entries(vendasPorAnoPorMes.value).forEach(([month, dias]) => {
    map[month] = dias.reduce((s, d) => s + d.totalValor, 0);
  });
  return map;
});

const totalAno = computed(() => {
  return Object.values(totalMesAno.value).reduce((s, v) => s + v, 0);
});

/* ============================
   TOTAL DO PERÍODO GERAL
============================ */
const totalPeriodo = computed(() => {
  if (tipoFiltro.value === 'dia') {
    return vendasFiltradas.value.reduce((s, v) => s + Number(v.valor_total || 0), 0);
  }

  if (tipoFiltro.value === 'mes') {
    return Object.values(totalPorDia.value).reduce((s, v) => s + v, 0);
  }

  if (tipoFiltro.value === 'ano') {
    return totalAno.value;
  }

  return 0;
});

async function recalcularBanco() {
  if (!confirm("Recalcular TODOS os valores do banco?")) return;

  await axios.post("http://127.0.0.1:8000/api/vendas/recalcular");
  await carregarVendas();

  alert("Valores recalculados com sucesso!");
}
async function buscarVendaParaAtualizar() {
  if (!atualizarVendaId.value) {
    return alert("Informe o ID da venda");
  }

  const venda = vendas.value.find(
    v => v.id === atualizarVendaId.value
  );

  if (!venda) {
    return alert("Venda não encontrada");
  }

 vendaSelecionada.value = {
  ...venda,
  codigoItem: venda.codigoItem ?? venda.id
};
}
watch(
  () => novaVenda.value.codigoItem,
  async (novoCodigo) => {
    console.log("Código digitado:", novoCodigo);

    if (!novoCodigo) return;

    try {
      const resp = await axios.get(
        `http://127.0.0.1:8000/api/produtos/${novoCodigo}`
      );

      console.log("Resposta da API:", resp.data);

      const produto = resp.data;

      novaVenda.value.nome = produto.nome;
      novaVenda.value.valor_unit = produto.preco;

    } catch (e) {
      console.error("Erro ao buscar produto", e);
      novaVenda.value.nome = "";
      novaVenda.value.valor_unit = null;
    }
  }
);
watch(
  () => vendaSelecionada.value.codigoItem,
  async (novoCodigo) => {
    if (!novoCodigo) return;

    try {
      const resp = await axios.get(
        `http://127.0.0.1:8000/api/produtos/${novoCodigo}`
      );

      const produto = resp.data;

      vendaSelecionada.value.nome = produto.nome;
      vendaSelecionada.value.valor_unit = produto.preco;

    } catch (e) {
      console.error("Erro ao buscar produto (atualizar)", e);
    }
  }
);
watch(
  () => vendaSelecionada.value.id,
  (novoId) => {
    if (!novoId) {
      vendaSelecionada.value.nome = "";
      return;
    }

    const venda = vendas.value.find(v => v.id === novoId);

    if (!venda) {
      vendaSelecionada.value.nome = "Venda não encontrada";
      return;
    }

    vendaSelecionada.value.nome = venda.nome;
  }
);

</script>

<style scoped>
.vendas-page {
  font-display: center;
  padding: 50px 20px;
  min-height: 100vh;
  background: #f9f9f9;
}

.vendas-page h1 {
  text-align: center;
  margin-top: 20px;
  margin-bottom: 30px;
  font-size: 28px;
  font-weight: bold;
}

/* Título de período */
.titulo-periodo {
  text-align: center;
  font-size: 22px;
  margin-top: 10px;
  margin-bottom: 20px;
  font-weight: bold;
}

/* Subtítulos */
.subtitulo-dia,
.subtitulo-mes {
  font-size: 18px;
  font-weight: bold;
  margin-bottom: 10px;
}

/* Card separando cada dia/mês */
.card-dia {
  background: #ffffff;
  padding: 18px;
  margin-bottom: 25px;
  border-radius: 10px;
  box-shadow: 0 2px 6px rgba(0,0,0,0.08);
}

/* Total do dia/mês */
.total-dia {
  text-align: right;
  margin-top: 8px;
  font-size: 15px;
}

/* Resumo / total do período */
.total-periodo {
  display: flex;
  justify-content: flex-end;
  max-width: 700px;
  margin: 0 auto 15px auto;
  padding: 10px 15px;
  background: #e9ecef;
  border-radius: 8px;
  font-weight: bold;
}

.admin-actions {
  display: flex;      
  flex-direction: row; 
  justify-content: center;
  align-items: center;
  gap: 15px;
  flex-wrap: nowrap;
  width: 100%;
  margin-bottom: 20px;
}

.btn-admin {
  display: inline-flex;
  justify-content: center;
  align-items: center;
  padding: 12px 18px;
  border-radius: 6px;
  border: none;
  background: #3f4143;
  color: #fff;
  cursor: pointer;
  white-space: nowrap;
  min-width: 100px;
  transition: background 0.2s;
}

.btn-admin:hover {
  background: #004f84;
}

/* Tabela */
.tabela-vendas {
  width: 100%;
  border-collapse: collapse;
  background: white;
  border-radius: 8px;
  overflow: hidden;
  margin-top: 10px;
}

.tabela-vendas th,
.tabela-vendas td {
  padding: 8px;
  text-align: center;
  border-bottom: 1px solid #ddd;
  font-size: 14px;
}

.tabela-vendas th {
  background: #007bff;
  color: white;
}

/* Modal */
.modal-overlay {
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background: rgba(0,0,0,0.6);
  display: flex;
  justify-content: center;
  align-items: center;
  z-index: 999;
}

.modal {
  background: white;
  padding: 25px;
  border-radius: 10px;
  width: 400px;
  max-height: 90vh;
  overflow-y: auto;
  box-shadow: 0 0 15px rgba(0,0,0,0.25);
}

.modal h2 {
  text-align: center;
  margin-bottom: 20px;
}

.modal input,
.modal select {
  width: 100%;
  padding: 8px;
  margin-bottom: 12px;
  border-radius: 6px;
  border: 1px solid #ccc;
  box-sizing: border-box;
}

.modal-buttons {
  display: flex;
  justify-content: space-between;
  margin-top: 15px;
}

.btn-salvar {
  background: #28a745;
  color: white;
  border: none;
  padding: 10px 14px;
  border-radius: 6px;
  cursor: pointer;
}

.btn-cancelar {
  background: #dc3545;
  color: white;
  border: none;
  padding: 10px 14px;
  border-radius: 6px;
  cursor: pointer;
}

/* Filtros */
.filtros {
  display: flex;
  justify-content: center;
  align-items: center;
  gap: 15px;
  margin-bottom: 25px;
}
</style>
