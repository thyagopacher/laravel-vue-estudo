# Laravel + Inertia + Vue — projeto de estudo

Projeto de estudo de Thyago Henrique Pacher: traduzir o fluxo clássico
jQuery/DataTables para Vue, usando Laravel + Inertia (caminho oficial).

Honestidade de nível: backend PHP/Laravel sênior; Vue em aprendizado,
este repo é a prova pública do processo.

## Como montar

```bash
composer create-project laravel/laravel laravel-vue-estudo
cd laravel-vue-estudo
composer require laravel/breeze --dev
php artisan breeze:install vue
# copie os arquivos deste esqueleto por cima (app/, routes/, resources/js/, database/)
php artisan migrate --seed
npm install && npm run dev
php artisan serve
```

## As 3 sessões

1. **Listagem estilo DataTables** — `Produtos/Index.vue`: busca + paginação
   vindas do controller (Inertia), sem montar `<tr>` na mão.
2. **Formulário com validação** — `Produtos/Form.vue` + `ProdutoRequest`:
   erros do Laravel aparecendo no componente.
3. **Login e rota protegida** — Breeze já entrega; confira que `/produtos`
   só abre logado e ajuste o layout.

## Mapa rápido jQuery → Vue

| jQuery | Vue |
|---|---|
| `$('#nome').val()` | `v-model="nome"` |
| `$('#btn').on('click')` | `@click="salvar"` |
| montar `<tr>` + append | `v-for="p in produtos.data"` |
| `.hide()` / `.show()` | `v-if` |
| DataTables ajax + `draw()` | props do Inertia + `router.get` com busca |
