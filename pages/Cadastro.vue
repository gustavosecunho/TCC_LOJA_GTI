<template>
  <div class="cadastro-page">
    <div class="form-container">
      <h1>Cadastro</h1>
      <form @submit.prevent="submitForm">
        <!-- Nome -->
        <div class="form-group">
          <label for="nome">Nome:</label>
          <input type="text" id="nome" v-model="form.nome" required />
        </div>

        <!-- Email -->
        <div class="form-group">
          <label for="email">E-mail:</label>
          <input type="email" id="email" v-model="form.email" required />
        </div>

        <!-- Senha -->
        <div class="form-group">
          <label for="senha">Senha:</label>
          <input type="password" id="senha" v-model="form.senha" required />
        </div>

        <!-- Confirmação de Senha -->
        <div class="form-group">
          <label for="confirma">Confirme a Senha:</label>
          <input type="password" id="confirma" v-model="form.confirma" required />
        </div>

        <!-- Botão -->
        <button type="submit" class="btn-submit">Cadastrar</button>
      </form>
    </div>
  </div>
</template>

<script setup>
import { reactive } from "vue";
import axios from "axios";
import { useRouter } from "vue-router";

const router = useRouter();

const form = reactive({
  nome: "",
  email: "",
  senha: "",
  confirma: ""
});

async function submitForm() {
  if (form.senha !== form.confirma) {
    alert("❌ As senhas não coincidem!");
    return;
  }

  try {
    const response = await axios.post("http://127.0.0.1:8000/api/users", {
      nome: form.nome,
      email: form.email,
      senha: form.senha
    });

    const usuario = response.data.user ?? response.data;

    alert(
`✅ Usuário cadastrado com sucesso!

🆔 ID: ${usuario.id}
👤 Nome: ${usuario.nome}
📧 Email: ${usuario.email}
`
    );

    // ✅ AGORA FUNCIONA
    router.push("/login");

  } catch (error) {
    console.error(error);
    alert("❌ Erro ao cadastrar usuário!");
  }
}
</script>

<style scoped>
.cadastro-page {
  display: flex;
  justify-content: center;
  align-items: center; /* centraliza verticalmente */
  min-height: 100vh;
  background-color: #f5f5f5;
  margin: 0;
  padding: 0; /* remove o padding que cria rolagem */
  box-sizing: border-box;
}


.form-container {
  background: white;
  padding: 30px 40px;
  border-radius: 10px;
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
  width: 100%;
  max-width: 400px;

  /* Centralização em relação à navbar */
  transform: translateY(-20px); /* ajusta se navbar estiver ocupando espaço */
}


h1 {
  text-align: center;
  margin-bottom: 20px;
  color: #222;
}

.form-group {
  display: flex;
  flex-direction: column;
  margin-bottom: 15px;
}

label {
  margin-bottom: 5px;
  font-weight: bold;
  color: #333;
}

input {
  padding: 10px;
  border-radius: 5px;
  border: 1px solid #ccc;
  font-size: 14px;
}

input:focus {
  border-color: #007bff;
  outline: none;
}

.btn-submit {
  width: 100%;
  padding: 10px;
  border: none;
  background-color: #007bff;
  color: white;
  font-weight: bold;
  border-radius: 5px;
  cursor: pointer;
  transition: background 0.3s;
}

.btn-submit:hover {
  background-color: #0056b3;
}
</style>
