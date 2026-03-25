<template>
  <div class="login-page">
    <div class="form-container">
      <h1>Conectar-se</h1>
      <form @submit.prevent="submitLogin">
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

        <!-- Botão -->
        <button type="submit" class="btn-submit">Entrar</button>
      </form>

      <p class="link-cadastro">
        Não tem conta? <router-link to="/cadastro">Cadastre-se</router-link>
      </p>
    </div>
  </div>
</template>

<script setup>
import axios from "axios";
import { reactive } from "vue";
import { useRouter } from "vue-router";

const router = useRouter();

const form = reactive({
  email: "",
  senha: ""
});

async function submitLogin() {
  try {
    const response = await fetch("http://127.0.0.1:8000/api/login", {
      method: "POST",
      headers: {
        "Content-Type": "application/json"
      },
      body: JSON.stringify(form)
    });

    const data = await response.json();

    if (!response.ok) {
      alert(data.error || "Erro ao fazer login");
      return;
    }

    // ✔ GUARDA SOMENTE O USUÁRIO
     localStorage.setItem("user", JSON.stringify(data));

    // ✔ GUARDA O TOKEN (se quiser proteger as rotas)
    if (data.token) {
      localStorage.setItem("token", data.token);
    }


    alert("Login realizado com sucesso!");

    // Redireciona após login
    router.push("/produtos");

  } catch (error) {
    alert("Erro de conexão com o servidor.");
  }
}
</script>


<style scoped>
.login-page {
  display: flex;
  justify-content: center;
  align-items: center; /* centraliza verticalmente */
  min-height: 100vh;
  background-color: #f5f5f5;
  margin: 0;
  padding: 0;
  box-sizing: border-box;
}

.form-container {
  background: white;
  padding: 30px 40px; /* mesmo que cadastro */
  border-radius: 10px;
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
  width: 100%;
  max-width: 400px;

  display: flex;
  flex-direction: column;
  gap: 15px; /* mesma distância entre campos que cadastro */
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
  padding: 10px; /* mesmo que cadastro */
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
  padding: 10px; /* mesmo que cadastro */
  border: none;
  background-color: #007bff;
  color: white;
  font-weight: bold;
  border-radius: 5px;
  cursor: pointer;
  transition: background 0.3s;
  margin-top: 10px; /* separa do último campo */
}

.btn-submit:hover {
  background-color: #0056b3;
}
</style>
