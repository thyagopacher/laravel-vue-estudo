<script setup>
// Sessão 1 — teu DataTables traduzido:
// busca e paginação vêm do controller; a lista se desenha com v-for.
import { ref, watch } from 'vue';
import { Head, Link, router } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';

const props = defineProps({
    produtos: Object, // paginator do Laravel
    busca: String,
});

const termo = ref(props.busca ?? '');
let timer;
watch(termo, (valor) => {
    clearTimeout(timer);
    timer = setTimeout(() => {
        router.get(route('produtos.index'), { busca: valor }, {
            preserveState: true,
            replace: true,
        });
    }, 300); // debounce, igual ao searchDelay do DataTables
});

const excluir = (id) => {
    if (confirm('Excluir este produto?')) {
        router.delete(route('produtos.destroy', id));
    }
};
</script>

<template>
    <Head title="Produtos" />
    <AuthenticatedLayout>
        <div class="mx-auto max-w-4xl p-6">
            <div class="mb-4 flex items-center justify-between">
                <h1 class="text-xl font-semibold">Produtos</h1>
                <Link :href="route('produtos.create')" class="rounded bg-gray-800 px-4 py-2 text-white">
                    Novo
                </Link>
            </div>

            <!-- v-model: sem $('#busca').val() -->
            <input v-model="termo" placeholder="Buscar..." class="mb-4 w-full rounded border p-2" />

            <table class="w-full border-collapse">
                <thead>
                    <tr class="border-b text-left">
                        <th class="p-2">Nome</th>
                        <th class="p-2">Preço</th>
                        <th class="p-2">Estoque</th>
                        <th class="p-2"></th>
                    </tr>
                </thead>
                <tbody>
                    <!-- v-for: sem montar <tr> com string -->
                    <tr v-for="p in produtos.data" :key="p.id" class="border-b">
                        <td class="p-2">{{ p.nome }}</td>
                        <td class="p-2">R$ {{ Number(p.preco).toFixed(2) }}</td>
                        <td class="p-2">{{ p.estoque }}</td>
                        <td class="p-2 text-right">
                            <Link :href="route('produtos.edit', p.id)" class="mr-3 underline">Editar</Link>
                            <button class="text-red-600 underline" @click="excluir(p.id)">Excluir</button>
                        </td>
                    </tr>
                    <tr v-if="produtos.data.length === 0">
                        <td colspan="4" class="p-4 text-center text-gray-500">Nada encontrado.</td>
                    </tr>
                </tbody>
            </table>

            <!-- paginação do Laravel, links prontos -->
            <div class="mt-4 flex gap-2">
                <Link
                    v-for="link in produtos.links"
                    :key="link.label"
                    :href="link.url ?? '#'"
                    v-html="link.label"
                    class="rounded border px-3 py-1"
                    :class="{ 'bg-gray-800 text-white': link.active, 'opacity-40': !link.url }"
                />
            </div>
        </div>
    </AuthenticatedLayout>
</template>
