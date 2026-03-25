<template>
  <div class="contato-page">
    <h1>Canal de Contato</h1>
    <p class="descricao">Envie sua mensagem para a loja. Responderemos o quanto antes!</p>

    <form class="form-contato" @submit.prevent="enviarMensagem">
      <label>Nome:</label>
      <input type="text" v-model="mensagem.nome" placeholder="Seu nome" required />

      <label>Email:</label>
      <input type="email" v-model="mensagem.email" placeholder="Seu email" required />

      <label>Mensagem:</label>
      <textarea v-model="mensagem.texto" placeholder="Digite sua mensagem..." rows="5" required></textarea>

      <button type="submit" :disabled="carregando">
        {{ carregando ? "Enviando..." : "Enviar" }}
      </button>
    </form>

    <!-- Lista de mensagens enviadas (opcional, pode remover depois) -->
    <div v-if="mensagens.length" class="mensagens-enviadas">
      <h2>Mensagens enviadas</h2>
      <ul>
        <li v-for="(msg, index) in mensagens" :key="index">
          <strong>{{ msg.nome }} ({{ msg.email }})</strong>: {{ msg.texto }}
        </li>
      </ul>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from "vue";
import axios from "axios";

// 📦 Estado do formulário
const mensagem = ref({ nome: "", email: "", texto: "" });
const mensagens = ref([]);
const carregando = ref(false);

// 📨 Envia a mensagem para o backend Laravel
async function enviarMensagem() {
  try {
    carregando.value = true;

    const response = await axios.post("http://127.0.0.1:8000/api/mensagens", mensagem.value);

    alert("Mensagem enviada com sucesso!");

    // Adiciona localmente à lista (opcional)
    mensagens.value.unshift(response.data.data);

    // Limpa o formulário
    mensagem.value = { nome: "", email: "", texto: "" };
  } catch (error) {
    console.error("Erro ao enviar mensagem:", error);
    alert("Erro ao enviar mensagem. Tente novamente.");
  } finally {
    carregando.value = false;
  }
}

// 🔄 (opcional) Carrega mensagens enviadas
onMounted(async () => {
  try {
    const response = await axios.get("http://127.0.0.1:8000/api/mensagens");
    mensagens.value = response.data;
  } catch {
    mensagens.value = [];
  }
});
</script>

<style scoped>
.contato-page {
  padding: 100px 20px;
  min-height: 100vh;
  background: #f5f5f5;
}

h1 {
  text-align: center;
  margin-bottom: 10px;
}

.descricao {
  text-align: center;
  margin-bottom: 30px;
  color: #555;
}

.form-contato {
  max-width: 500px;
  margin: 0 auto;
  background: white;
  padding: 20px;
  border-radius: 8px;
  box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
  display: flex;
  flex-direction: column;
  gap: 15px;
}

input,
textarea {
  padding: 10px;
  border: 1px solid #ccc;
  border-radius: 5px;
}

button {
  padding: 10px;
  border: none;
  border-radius: 5px;
  background: #007bff;
  color: white;
  cursor: pointer;
  transition: background 0.3s;
}

button:hover {
  background: #0056b3;
}

button[disabled] {
  opacity: 0.6;
  cursor: not-allowed;
}

.mensagens-enviadas {
  margin-top: 40px;
  max-width: 600px;
  margin-left: auto;
  margin-right: auto;
}

.mensagens-enviadas h2 {
  margin-bottom: 10px;
  text-align: center;
}

.mensagens-enviadas ul {
  list-style: none;
  padding: 0;
}

.mensagens-enviadas li {
  background: #fff;
  padding: 10px;
  border-radius: 5px;
  margin-bottom: 8px;
  box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
}
</style>
