
import { createRouter, createWebHistory } from "vue-router";

import Produtos from "../pages/Produtos.vue";
import Pedidos from "../pages/Pedidos.vue";
import MeusPedidos from "../pages/MeusPedidos.vue";
import Contato from "../pages/Contato.vue";
import Carrinho from "../pages/Carrinho.vue";
import Cadastro from "../pages/Cadastro.vue";
import ProductDetail from "../pages/ProductDetail.vue";
import Login from "../pages/Login.vue";
import Vendas from "../pages/Vendas.vue";
import Estoque from "../pages/Estoque.vue";
import ConfirmarCompra from "../pages/ConfirmarCompra.vue";


const routes = [
  { path: "/", redirect: "/produtos" }, 
  { path: "/produtos", component: Produtos },
  { path: "/pedidos", component: Pedidos },
  { path: "/meusPedidos", component: MeusPedidos },
  { path: "/contato", component: Contato },
  { path: "/carrinho", component: Carrinho },
  { path: "/cadastro", component: Cadastro },
  { path: "/login", component: Login},
  { path: "/vendas", component: Vendas},
  { path: "/estoque", component: Estoque },
  { path: "/confirmarcompra", component: ConfirmarCompra },
  { path: "/produto/:id", name: "ProdutoDetalhe", component: ProductDetail },
  
];

const router = createRouter({
  history: createWebHistory(), 
  routes,
});

export default router;
