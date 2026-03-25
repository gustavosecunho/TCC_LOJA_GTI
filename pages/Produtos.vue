<template>
  <div class="produtos-page">
   <FaixaCentral>

      <Navbar @resultadoBusca="resultados = $event" />

      <!-- Ações de administrador -->
      <div v-if="isAdmin" class="admin-actions">
        <button class="btn-admin" @click="abrirModalAdicionar">➕ Adicionar</button>
        <button class="btn-admin" @click="abrirModalEditarProduto">✏️ Editar Produto</button>
        <button class="btn-admin" @click="abrirModalDeletarProduto">🗑️ Deletar Produto</button>
      </div>

      <!-- Lista de produtos -->
      <div class="grid-container">
        <div
          v-for="p in produtosPagina"
          :key="p.id"
          class="product-link"
                >
          <ProductCard :produto="p" />
        </div>
      </div>

      <!-- Paginação -->
      <div class="pagination">
        <button @click="paginaAnterior" :disabled="paginaAtual === 1">Anterior</button>
        <span>Página {{ paginaAtual }} de {{ totalPaginas }}</span>
        <button @click="proximaPagina" :disabled="paginaAtual === totalPaginas">Próxima</button>

        <label for="itens-por-pagina" class="itens-label">Itens por página:</label>
        <select id="itens-por-pagina" v-model.number="itensPorPagina" @change="paginaAtual = 1">
          <option :value="10">10</option>
          <option :value="20">20</option>
          <option :value="50">50</option>
        </select>
      </div>
   </FaixaCentral>

    <!-- Modal de Adição/Edição -->
    <div v-if="showModal" class="modal-overlay">
      <div class="modal">
        <h2>{{ editando ? 'Editar Produto' : 'Adicionar Produto' }}</h2>

        <div class="form-group">
          <label>Nome</label>
          <input v-model="produtoEdit.nome" type="text" placeholder="Nome do produto" />
        </div>

        <div class="form-group">
          <label>Preço</label>
          <input v-model.number="produtoEdit.preco" type="number" placeholder="Preço" step="0.01" />
        </div>

        <div class="form-group">
          <label>Descrição</label>
          <textarea v-model="produtoEdit.descricao" placeholder="Descrição do produto"></textarea>
        </div>

        <div class="form-group">
          <label>Categoria</label>
          <input v-model="produtoEdit.categoria" type="text" placeholder="Categoria" />
        </div>

        <div class="form-group">
          <label>Opções</label>
          <!-- agora usamos opcoesText como string editável; convertemos para array ao salvar -->
          <input v-model="opcoesText" type="text" placeholder="Cores separados por vírgula" />
          <small class="hint">Separe por vírgula Cores ou Sabores — Azul, Verde, Frango, Carne </small>
        </div>

        <div class="form-group">
          <label>Tamanhos</label>
          <!-- agora usamos opcoesText como string editável; convertemos para array ao salvar -->
          <input v-model="tamanhosText" type="text" placeholder="Tamanhos separados por vírgula" />
          <small class="hint">Separe por vírgula os Tamanhos — P, M, G</small>
        </div>

        <div class="form-group">
          <label>Imagem</label>
          <input type="file" @change="handleImage" />
          <img v-if="produtoEdit.imagem" :src="produtoEdit.imagem" class="preview" />
        </div>

        <div class="modal-buttons">
          <button @click="salvarProduto" class="btn-salvar">
            {{ editando ? 'Salvar Alterações' : 'Adicionar' }}
          </button>
          <button @click="fecharModal" class="btn-cancelar">Cancelar</button>
        </div>
      </div>
    </div>

   <!-- Modal Editar Produto -->
   <div v-if="showModalEditar" class="modal-overlay">
     <div class="modal">
       <h2>Editar Produto</h2>
       <div class="form-group">
         <label>Pesquisar por Nome ou ID</label>
         <input v-model="buscaProduto" type="text" placeholder="Digite o nome ou ID do produto" />
       </div>

       <div class="modal-buttons">
        <button @click="buscarProdutoParaEditar" class="btn-salvar">Buscar</button>
        <button class="btn-cancelar" @click="cancelarBusca">Cancelar</button>
      </div>


       <div v-if="produtoEdit.id">
         <div class="form-group">
           <label>Nome</label>
           <input v-model="produtoEdit.nome" type="text" />
         </div>
         <div class="form-group">
           <label>Preço</label>
           <input v-model.number="produtoEdit.preco" type="number" step="0.01" />
         </div>
         <div class="form-group">
           <label>Descrição</label>
           <textarea v-model="produtoEdit.descricao"></textarea>
         </div>
         <div class="form-group">
           <label>Categoria</label>
           <input v-model="produtoEdit.categoria" type="text" />
         </div>

         <div class="form-group">
           <label>Opções</label>
           <input v-model="opcoesText" type="text" placeholder="Editar opções separadas por vírgula" />
           <small class="hint">Separe por vírgula — ex: P, M, G</small>
         </div>

         <div class="form-group">
          <label>Tamanhos</label>
          <!-- agora usamos opcoesText como string editável; convertemos para array ao salvar -->
          <input v-model="tamanhosText" type="text" placeholder="Tamanhos separados por vírgula" />
          <small class="hint">Separe por vírgula os Tamanhos — P, M, G</small>
        </div>

         <div class="form-group">
          <label>Imagem</label>
          <input type="file" @change="handleImage" />
          <img v-if="produtoEdit.imagem" :src="produtoEdit.imagem" class="preview" />
        </div>

         <div class="form-group">
           <label>Senha do Administrador</label>
           <input v-model="senhaAdmin" type="password" placeholder="Digite a senha" />
         </div>

         <div class="modal-buttons">
           <button @click="confirmarAtualizacao" class="btn-salvar">Salvar Alterações</button>
           <button @click="fecharModalEditar" class="btn-cancelar">Cancelar</button>
         </div>
       </div>
     </div>
   </div>

   <!-- Modal Deletar Produto -->
    <div v-if="showModalDeletar" class="modal-overlay">
      <div class="modal">
        <h2>Excluir Produto</h2>
        <div class="form-group">
          <label>Pesquisar por Nome ou ID</label>
          <input v-model="buscaProduto" type="text" placeholder="Digite o nome ou ID" />
        </div>
        <div class="form-group">
          <label>Senha do Administrador</label>
          <input v-model="senhaAdmin" type="password" placeholder="Digite a senha" />
        </div>
        <div class="modal-buttons">
          <button @click="confirmarExclusao" class="btn-salvar">Excluir</button>
          <button @click="fecharModalDeletar" class="btn-cancelar">Cancelar</button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import axios from "axios";
import { ref, computed, reactive, onMounted, watch } from "vue";
import ProductCard from "../components/ProductCard.vue";
import FaixaCentral from "../components/FaixaCentral.vue";
import Navbar from "../components/Navbar.vue";

// ===============================
// 📦 Dados reativos iniciais
// ===============================
const produtos = ref([]);
const resultados = ref([]);

const user = ref(null);

// ===============================
// 🔐 Carregar usuário do Storage
// ===============================
function loadUserFromStorage() {
  const raw = localStorage.getItem("user");
  if (!raw) {
    user.value = null;
    console.log("[Auth] nenhum usuário no localStorage");
    return;
  }

  try {
    const parsed = JSON.parse(raw);
    user.value = parsed.user ? parsed.user : parsed;
    console.log("[Auth] usuário carregado:", user.value);
  } catch (e) {
    console.warn("[Auth] erro ao parsear user:", raw);
    user.value = null;
  }
}

// ===============================
// 👑 Verifica admin
// ===============================
const isAdmin = computed(() => {
  if (!user.value) return false;
  const v = user.value.is_admin ?? user.value.isAdmin ?? user.value.admin;
  return v === true || v === 1 || v === "1" || v === "true";
});

// ===============================
// 📄 Paginação
// ===============================
const itensPorPagina = ref(10);
const paginaAtual = ref(1);

const totalPaginas = computed(() =>
  Math.max(1, Math.ceil(produtos.value.length / itensPorPagina.value))
);

const produtosPagina = computed(() => {
  const start = (paginaAtual.value - 1) * itensPorPagina.value;
  return produtos.value.slice(start, start + itensPorPagina.value);
});

// Agora que paginaAtual existe, podemos observar resultados
watch(resultados, (valor) => {
  if (Array.isArray(valor) && valor.length > 0) {
    produtos.value = valor;
    paginaAtual.value = 1;
  } else {
    carregarProdutos();
  }
});

// ===============================
// 📝 Modal e edição
// ===============================
const showModal = ref(false);
const editando = ref(false);

const produtoEdit = reactive({
  id: null,
  nome: "",
  preco: 0,
  descricao: "",
  categoria: "",
  opcoes: [],
  tamanhos: [],
  imagem: ""
});

const opcoesText = ref("");
const tamanhosText = ref("");

// ===============================
// 📡 Conexão com Laravel / UI modais
// ===============================
const showModalEditar = ref(false);
const showModalDeletar = ref(false);
const buscaProduto = ref("");
const senhaAdmin = ref("");

// ===============================
// 🔄 Carregar Produtos
// ===============================
function carregarProdutos() {
  axios.get("http://127.0.0.1:8000/api/produtos")
    .then((res) => {
      produtos.value = res.data || [];
    })
    .catch((err) => {
      console.error("Erro carregando produtos:", err);
      produtos.value = [];
    });
}

// ===============================
// ➕ Abrir modal adicionar
// ===============================
function abrirModalAdicionar() {
  editando.value = false;
  Object.assign(produtoEdit, {
    id: null,
    nome: "",
    preco: 0,
    descricao: "",
    categoria: "",
    opcoes: [],
    tamanhos: [],
    imagem: ""
  });

  opcoesText.value = "";
  tamanhosText.value = "";
  showModal.value = true;
}

// ===============================
// ❌ Fechar modal
// ===============================
function fecharModal() {
  showModal.value = false;
  opcoesText.value = "";
  tamanhosText.value = "";
}


// ===============================
// 🖼️ Carregar imagem (base64 preview)
// ===============================
function handleImage(e) {
  const file = e.target.files && e.target.files[0];
  if (file) {
    const reader = new FileReader();
    reader.onload = () => {
      produtoEdit.imagem = reader.result;
    };
    reader.readAsDataURL(file);
  }
}

// ===============================
// 🔄 Sincronizar OPÇÕES e TAMANHOS
// ===============================
function syncOpcoesToArray() {
  if (!opcoesText.value) {
    produtoEdit.opcoes = [];
    return;
  }
  produtoEdit.opcoes = opcoesText.value
    .split(",")
    .map(s => s.trim())
    .filter(Boolean);
}

function syncTamanhosToArray() {
  if (!tamanhosText.value) {
    produtoEdit.tamanhos = [];
    return;
  }
  produtoEdit.tamanhos = tamanhosText.value
    .split(",")
    .map(s => s.trim())
    .filter(Boolean);
}

// ===============================
// 💾 Salvar Produto (POST ou PUT)
// ===============================
async function salvarProduto() {
  syncOpcoesToArray();
  syncTamanhosToArray();

  const url = editando.value
    ? `http://127.0.0.1:8000/api/produtos/${produtoEdit.id}`
    : "http://127.0.0.1:8000/api/produtos";

  const metodo = editando.value ? "put" : "post";

  try {
    await axios[metodo](url, produtoEdit);
    alert(editando.value ? "Produto atualizado!" : "Produto adicionado!");
    showModal.value = false;
    carregarProdutos();
  } catch (err) {
    console.error("Erro ao salvar produto:", err);
    alert("Erro ao salvar produto.");
  } finally {
    opcoesText.value = "";
    tamanhosText.value = "";
  }
}

// ===============================
// 🔧 Modais auxiliares
// ===============================
function abrirModalEditarProduto() {
  showModalEditar.value = true;
  buscaProduto.value = "";
  senhaAdmin.value = "";
  Object.assign(produtoEdit, {
    id: null,
    nome: "",
    preco: 0,
    descricao: "",
    categoria: "",
    opcoes: [],
    tamanhos: [],
    imagem: ""
  });
  opcoesText.value = "";
  tamanhosText.value = "";
}

function fecharModalEditar() {
  showModalEditar.value = false;
  opcoesText.value = "";
  tamanhosText.value = "";
  
}

function abrirModalDeletarProduto() {
  showModalDeletar.value = true;
  buscaProduto.value = "";
  senhaAdmin.value = "";
}
function cancelarBusca() {
  showModalEditar.value = false;
  buscaProduto.value = ""; // opcional: limpar o campo
}

function fecharModalDeletar() {
  showModalDeletar.value = false;
  opcoesText.value = "";
  tamanhosText.value = "";
}

// ===============================
// 🔍 Buscar produto para edição
// ===============================
function safeParseArrayField(field) {
  // trata array | JSON string | CSV string | undefined
  if (Array.isArray(field)) return field;
  if (typeof field === "string") {
    const s = field.trim();
    if (!s) return [];
    // tenta JSON
    try {
      const parsed = JSON.parse(s);
      if (Array.isArray(parsed)) return parsed.map(x => String(x).trim()).filter(Boolean);
    } catch (e) {
      // não JSON -> cai para CSV
    }
    return s.split(",").map(x => x.trim()).filter(Boolean);
  }
  return [];
}

function buscarProdutoParaEditar() {
  if (!buscaProduto.value) return alert("Digite o nome ou ID!");

  axios.get("http://127.0.0.1:8000/api/produtos")
    .then(res => {
      const lista = res.data || [];
      const produto = lista.find(
        p => p.id == buscaProduto.value || (p.nome && p.nome.toLowerCase() === buscaProduto.value.toLowerCase())
      );

      if (!produto) return alert("Produto não encontrado!");

      Object.assign(produtoEdit, {
        id: produto.id ?? null,
        nome: produto.nome ?? "",
        preco: Number(produto.preco ?? 0),
        descricao: produto.descricao ?? "",
        categoria: produto.categoria ?? "",
        imagem: produto.imagem ?? ""
      });

      // OPÇÕES
      const opcoesArr = safeParseArrayField(produto.opcoes);
      produtoEdit.opcoes = opcoesArr;
      opcoesText.value = opcoesArr.join(", ");

      // TAMANHOS
      const tamanhosArr = safeParseArrayField(produto.tamanhos);
      produtoEdit.tamanhos = tamanhosArr;
      tamanhosText.value = tamanhosArr.join(", ");

    })
    .catch((err) => {
      console.error("Erro ao buscar produto:", err);
      alert("Erro ao buscar produto.");
    });
}

// ===============================
// 🔑 Validar senha admin
// ===============================
async function validarSenhaAdmin() {
  if (!user.value) {
    alert("Nenhum usuário logado!");
    return false;
  }

  try {
    const res = await axios.post("http://127.0.0.1:8000/api/verificar-senha", {
      user_id: user.value.id,
      senha: senhaAdmin.value
    });

    return res.data.valid === true;
  } catch (error) {
    console.error("Erro validar senha:", error);
    alert("Erro ao validar senha!");
    return false;
  }
}

// ===============================
// 🔄 Confirmar atualização
// ===============================
async function confirmarAtualizacao() {
  const senhaOk = await validarSenhaAdmin();
  if (!senhaOk) return;

  syncOpcoesToArray();
  syncTamanhosToArray();

  try {
    await axios.put(`http://127.0.0.1:8000/api/produtos/${produtoEdit.id}`, produtoEdit);
    alert("Produto atualizado!");
    carregarProdutos();
    fecharModalEditar();
  } catch (err) {
    console.error("Erro ao atualizar:", err);
    alert("Erro ao atualizar produto.");
  } finally {
    opcoesText.value = "";
    tamanhosText.value = "";
  }
}

// ===============================
// 🗑️ Confirmar exclusão
// ===============================
async function confirmarExclusao() {
  const senhaOk = await validarSenhaAdmin();
  if (!senhaOk) return;

  try {
    const res = await axios.get("http://127.0.0.1:8000/api/produtos");
    const lista = res.data || [];
    const produto = lista.find(
      p => p.id == buscaProduto.value || (p.nome && p.nome.toLowerCase() === buscaProduto.value.toLowerCase())
    );

    if (!produto) return alert("Produto não encontrado!");

    if (!confirm(`Excluir "${produto.nome}"?`)) return;

    await axios.delete(`http://127.0.0.1:8000/api/produtos/${produto.id}`);
    alert("Produto excluído!");
    carregarProdutos();
    fecharModalDeletar();
  } catch (err) {
    console.error("Erro ao excluir:", err);
    alert("Erro ao excluir produto.");
  }
}

// ===============================
// ⏪ Paginação
// ===============================
function paginaAnterior() {
  if (paginaAtual.value > 1) paginaAtual.value--;
}

function proximaPagina() {
  if (paginaAtual.value < totalPaginas.value) paginaAtual.value++;
}

// ===============================
// ▶️ Inicialização
// ===============================
onMounted(() => {
  loadUserFromStorage();
  carregarProdutos();
});
</script>

<style scoped>
/* ======= Layout Geral ======= */
.produtos-page {
  background-color: #f9f9f9;
  min-height: 100vh;
  padding-top: 90px;
  margin: 0;
  padding: 0;
}

.product-link {
  display: block;
  text-decoration: none;
  color: inherit;
}

.admin-actions {
  display: flex;
  justify-content: center;
  gap: 15px;
  margin-bottom: 25px;
}

.btn-admin {
  background-color: #3f4143;
  color: white;
  border: none;
  padding: 12px 18px;
  border-radius: 6px;
  font-weight: bold;
  cursor: pointer;
  transition: background 0.3s;
}

.btn-admin:hover {
  background-color: #004f84;
}

.grid-container {
  align-items: stretch;
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
  gap: 28px;               /* 🔥 mais espaço entre cards */
  padding: 10px 20px;     /* 🔥 espaço lateral */
  margin-bottom: 30px;
}

/* ======= Paginação ======= */
.pagination {
  display: flex;
  justify-content: center;
  align-items: center;
  gap: 15px;
  flex-wrap: wrap;
  margin-bottom: 30px;
}

.pagination button {
  background-color: #2f3032;
  border: none;
  color: white;
  padding: 8px 14px;
  border-radius: 5px;
  cursor: pointer;
}

.pagination button:disabled {
  background-color: #ccc;
  cursor: not-allowed;
}

.pagination select {
  padding: 6px 10px;
  border-radius: 6px;
  border: 1px solid #ccc;
  background: white;
  font-size: 14px;
  cursor: pointer;
}

.itens-label {
  font-weight: bold;
  font-size: 14px;
}

/* ======= Modal ======= */
.modal-overlay {
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background: rgba(0, 0, 0, 0.6);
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
  box-shadow: 0 0 15px rgba(0, 0, 0, 0.25);
}

.modal h2 {
  text-align: center;
  margin-bottom: 20px;
}

.form-group {
  margin-bottom: 12px;
}

.form-group label {
  font-weight: bold;
  display: block;
  margin-bottom: 5px;
}

.form-group input,
.form-group textarea {
  width: 100%;
  padding: 8px;
  border-radius: 6px;
  border: 1px solid #ccc;
  box-sizing: border-box;
}

.hint {
  display: block;
  font-size: 12px;
  color: #666;
  margin-top: 4px;
}

.preview {
  width: 100%;
  max-height: 150px;
  object-fit: contain;
  margin-top: 10px;
  border-radius: 6px;
  border: 1px solid #ddd;
}

/* Botões modal */
.modal-buttons {
  display: flex;
  justify-content: space-between;
  margin-top: 15px;
}

.btn-salvar {
  background-color: #28a745;
  color: white;
  border: none;
  padding: 10px 14px;
  border-radius: 6px;
  cursor: pointer;
}

.btn-cancelar {
  background-color: #dc3545;
  color: white;
  border: none;
  padding: 10px 14px;
  border-radius: 6px;
  cursor: pointer;
}
</style>
