<template>
  <div class="estoque-page">
    <h1>Controle de Estoque</h1>
    <button class="btn-atualizar" @click="atualizarBanco">
      🔄 Atualizar Estoque
    </button>

    <!-- Botões de Ação -->
    <div class="admin-actions">
      <button class="btn-admin" @click="abrirModal('adicionar')">➕ Adicionar</button>
      <button class="btn-admin" @click="abrirModal('atualizar')">✏️ Atualizar</button>
      <button class="btn-admin" @click="abrirModal('deletar')">🗑️ Deletar</button>
    </div>

    <!-- Modal Adicionar -->
    <div v-if="modalAberta === 'adicionar'" class="modal-overlay">
      <div class="modal">
        <h2>Adicionar Produto</h2>

        <div class="form-group">
          <label>Nome</label>
          <input v-model="novoItem.nome" type="text" />
        </div>

        <div class="form-group">
          <label>Descrição</label>
          <textarea v-model="novoItem.descricao"></textarea>
        </div>

        <div class="form-group">
          <label>Quantidade</label>
          <input v-model.number="novoItem.quantidade" type="number" min="0" />
        </div>

        <div class="form-group">
          <label>Preço</label>
          <input v-model.number="novoItem.preco" type="number" step="0.01" />
        </div>

        <div class="form-group">
          <label>Categoria</label>
          <input v-model="novoItem.categoria" type="text" />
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
          <input type="file" @change="handleImage(novoItem)" />
          <img v-if="novoItem.imagem" :src="novoItem.imagem" class="preview" />
        </div>

        <div class="modal-buttons">
          <button class="btn-salvar" @click="adicionarProduto">Adicionar</button>
          <button class="btn-cancelar" @click="fecharModal">Cancelar</button>
        </div>
      </div>
    </div>

    <!-- Modal Atualizar -->
    <div v-if="modalAberta === 'atualizar'" class="modal-overlay">
      <div class="modal">
        <h2>Atualizar Produto</h2>

        <div class="form-group">
          <label>Pesquisar por ID</label>
          <input v-model.number="atualizarId" type="number" />
        </div>
        <div class="modal-buttons">
          <button class="btn-salvar" @click="buscarProdutoParaAtualizar">Buscar</button>
          <button class="btn-cancelar" @click="cancelarBusca">Cancelar</button>
        </div>

        <div v-if="atualizarItem.id">
          <div class="form-group">
            <label>Nome</label>
            <input v-model="atualizarItem.nome" type="text" />
          </div>

          <div class="form-group">
            <label>Descrição</label>
            <textarea v-model="atualizarItem.descricao"></textarea>
          </div>

          <div class="form-group">
            <label>Quantidade</label>
            <input v-model.number="atualizarItem.quantidade" type="number" min="0" />
          </div>

          <div class="form-group">
            <label>Preço</label>
            <input v-model.number="atualizarItem.preco" type="number" step="0.01" />
          </div>

          <div class="form-group">
            <label>Categoria</label>
            <input v-model="atualizarItem.categoria" type="text" />
          </div>

          <div class="form-group">
          <label>Opções</label>
          <!-- agora usamos opcoesText como string editável; convertemos para array ao salvar -->
          <input v-model="opcoesTextAtualizar" type="text" placeholder="Cores separados por vírgula" />
          <small class="hint">Separe por vírgula Cores ou Sabores — Azul, Verde, Frango, Carne </small>
        </div>

        <div class="form-group">
          <label>Tamanhos</label>
          <!-- agora usamos opcoesText como string editável; convertemos para array ao salvar -->
          <input v-model="tamanhosTextAtualizar" type="text" placeholder="Tamanhos separados por vírgula" />
          <small class="hint">Separe por vírgula os Tamanhos — P, M, G</small>
        </div>

          <div class="form-group">
            <label>Imagem</label>
            <input type="file" @change="handleImage(atualizarItem)" />
            <img v-if="atualizarItem.imagem" :src="atualizarItem.imagem" class="preview" />
          </div>

          <div class="form-group">
            <label>Senha do Administrador</label>
            <input v-model="senhaAdmin" type="password" />
          </div>

          <div class="modal-buttons">
            <button class="btn-salvar" @click="confirmarAtualizacao">Salvar Alterações</button>
            <button class="btn-cancelar" @click="fecharModal">Cancelar</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Modal Deletar -->
    <div v-if="modalAberta === 'deletar'" class="modal-overlay">
      <div class="modal">
        <h2>Deletar Produto</h2>

        <div class="form-group">
          <label>ID do Produto</label>
          <input v-model.number="deletarId" type="number" />
        </div>

        <div class="form-group">
          <label>Senha do Administrador</label>
          <input v-model="senhaAdmin" type="password" />
        </div>

        <div class="modal-buttons">
          <button class="btn-salvar" @click="confirmarExclusao">Excluir</button>
          <button class="btn-cancelar" @click="fecharModal">Cancelar</button>
        </div>
      </div>
    </div>

    <div class="resumo-estoque">
      <p><strong>Total de Itens em Estoque:</strong> {{ totalQuantidade }}</p>
      <p><strong>Valor Total do Estoque:</strong> R$ {{ valorTotalEstoque.toFixed(2) }}</p>
    </div>

    <!-- Tabela de Produtos -->
    <table class="tabela-estoque">
      <thead>
        <tr>
          <th>ID</th>
          <th>Nome</th>
          <th>Descrição</th>
          <th>Quantidade</th>
          <th>Preço</th>
          <th>Categoria</th>
          <th>Opções</th>
          <th>Tamanhos</th>

          
        </tr>
      </thead>
      <tbody>
        <tr v-for="item in estoque" :key="item.id">
          <td>{{ item.id }}</td>
          <td>{{ item.nome }}</td>
          <td>{{ item.descricao }}</td>
          <td>{{ item.quantidade }}</td>
          <td>{{ item.preco.toFixed(2) }}</td>
          <td>{{ item.categoria }}</td>
          <td>{{ item.opcoes }}</td>
          <td>{{ item.tamanhos }}</td>
          
        </tr>
      </tbody>
    </table>
  </div>
</template>

<script setup>
import { ref, reactive, onMounted, computed } from "vue";
import axios from "axios";

const estoque = ref([]);
const modalAberta = ref(null);

const novoItem = reactive({ nome: "", descricao: "", quantidade: 0, preco: 0, categoria: "", imagem: "",tamanhos:[],opcoes:[] });
const atualizarItem = reactive({ id: null, nome: "", descricao: "", quantidade: 0, preco: 0, categoria: "", imagem: "",tamanhos:[],opcoes:[] });

const atualizarId = ref(null);
const deletarId = ref(null);
const senhaAdmin = ref("");
const opcoesText = ref("");
const tamanhosText = ref("");
const opcoesTextAtualizar = ref("");
const tamanhosTextAtualizar = ref("");



// Computed para resumo do estoque
const totalQuantidade = computed(() => 
  estoque.value.reduce((acc, item) => acc + (item.quantidade || 0), 0)
);

const valorTotalEstoque = computed(() => 
  estoque.value.reduce((acc, item) => acc + ((item.quantidade || 0) * (item.preco || 0)), 0)
);

// Abrir/fechar modal
function abrirModal(tipo) { modalAberta.value = tipo; }
function fecharModal() { modalAberta.value = null; senhaAdmin.value = ""; }

// Carregar estoque
async function carregarEstoque() {
  try {
    const res = await axios.get("http://127.0.0.1:8000/api/estoque");
    estoque.value = res.data;
  } catch (err) {
    alert("Erro ao carregar estoque");
  }
}
onMounted(carregarEstoque);

async function adicionarProduto() {
  try {

    // Converte texto em array
    novoItem.opcoes = opcoesText.value
      .split(",")
      .map(v => v.trim())
      .filter(v => v !== "");

    novoItem.tamanhos = tamanhosText.value
      .split(",")
      .map(v => v.trim())
      .filter(v => v !== "");

    const res = await axios.post("http://127.0.0.1:8000/api/estoque", novoItem);

    estoque.value.push(res.data);

    // Limpar formulário
    Object.assign(novoItem, { nome:"", descricao:"", quantidade:0, preco:0, categoria:"", imagem:"", tamanhos:[], opcoes:[] });
    opcoesText.value = "";
    tamanhosText.value = "";

    fecharModal();
  } catch {
    alert("Erro ao adicionar produto");
  }
}


// Atualizar

function cancelarBusca() {
  fecharModal(); // ou modalAberta.value = null
}

async function buscarProdutoParaAtualizar() {
  if (!atualizarId.value) return alert("Informe o ID");

  const prod = estoque.value.find(p => p.id === atualizarId.value);
  if (!prod) return alert("Produto não encontrado");

  Object.assign(atualizarItem, prod);

  // Preencher campos de texto para edição
  opcoesTextAtualizar.value = (prod.opcoes || []).join(", ");
  tamanhosTextAtualizar.value = (prod.tamanhos || []).join(", ");
}

async function confirmarAtualizacao() {
  if (!senhaAdmin.value) return alert("Senha necessária!");

  // Converter campos editados
  atualizarItem.opcoes = opcoesTextAtualizar.value
    .split(",")
    .map(v => v.trim())
    .filter(v => v !== "");

  atualizarItem.tamanhos = tamanhosTextAtualizar.value
    .split(",")
    .map(v => v.trim())
    .filter(v => v !== "");

  try {
    await axios.put(`http://127.0.0.1:8000/api/estoque/${atualizarItem.id}`, atualizarItem);
    await carregarEstoque();
    fecharModal();
  } catch {
    alert("Erro ao atualizar");
  }
}



// Deletar
async function confirmarExclusao() {
  if (!senhaAdmin.value) return alert("Senha necessária!");
  if (!deletarId.value) return alert("Informe o ID");
  try {
    await axios.delete(`http://127.0.0.1:8000/api/estoque/${deletarId.value}`);
    estoque.value = estoque.value.filter(i => i.id !== deletarId.value);
    fecharModal();
  } catch { alert("Erro ao deletar"); }
}

// Upload de imagem
function handleImage(item) {
  const file = event.target.files[0];
  if (!file) return;
  const reader = new FileReader();
  reader.onload = () => { item.imagem = reader.result; };
  reader.readAsDataURL(file);
}
async function atualizarBanco() {
  await carregarEstoque();
}
</script>

<style scoped>
  .btn-atualizar {
  background: #dc3545;
  color: white;
  border: none;
  padding: 10px 14px;
  border-radius: 6px;
  cursor: pointer;
  margin-bottom: 15px;
  display: block;
  margin-left: 0;
}

.btn-atualizar:hover {
  background: #b02a37;
}


.estoque-page 
{ 
  font-display: center;
  padding: 50px 20px; 
  min-height: 100vh; 
  background: #f9f9f9; 
}
.estoque-page h1 {
  text-align: center;    
  margin-top: 20px;       
  margin-bottom: 30px;     
  font-size: 28px;         
  font-weight: bold;      
}
.resumo-estoque {
  display: flex;
  justify-content: space-between;
  max-width: 600px;
  margin: 0 auto 15px auto;
  padding: 10px 15px;
  background: #e9ecef;
  border-radius: 8px;
  font-weight: bold;
}
.admin-actions { display:flex; justify-content:center; gap:15px; margin-bottom:20px; }
.btn-admin { padding:12px 18px; border:none; background:#3f4143; color:white; border-radius:6px; cursor:pointer; }
.btn-admin:hover { background:#004f84; }
.tabela-estoque { width:100%; border-collapse: collapse; background:white; border-radius:8px; overflow:hidden; margin-top:30px; }
.tabela-estoque th, .tabela-estoque td { padding:8px; text-align:center; border-bottom:1px solid #ddd; font-size:14px; word-wrap:break-word; }
.tabela-estoque th { background:#007bff; color:white; }
.modal-overlay { position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.6); display:flex; justify-content:center; align-items:center; z-index:999; }
.modal { background:white; padding:25px; border-radius:10px; width:400px; max-height:90vh; overflow-y:auto; box-shadow:0 0 15px rgba(0,0,0,0.25); }
.modal h2 { text-align:center; margin-bottom:20px; }
.form-group { margin-bottom:12px; }
.form-group label { font-weight:bold; display:block; margin-bottom:5px; }
.form-group input, .form-group textarea { width:100%; padding:8px; border-radius:6px; border:1px solid #ccc; box-sizing:border-box; }
.preview { width:100%; max-height:150px; object-fit:contain; margin-top:10px; border-radius:6px; border:1px solid #ddd; }
.modal-buttons { display:flex; justify-content:space-between; margin-top:15px; }
.btn-salvar { background:#28a745; color:white; border:none; padding:10px 14px; border-radius:6px; cursor:pointer; }
.btn-cancelar { background:#dc3545; color:white; border:none; padding:10px 14px; border-radius:6px; cursor:pointer; }
</style>
