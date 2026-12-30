<script setup>
// Sessão 2 — formulário com validação do Laravel:
// form.errors.nome é o erro do FormRequest, sem montar alerta na mão.
import { Head, Link, useForm } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';

const props = defineProps({
    produto: { type: Object, default: null },
});

const form = useForm({
    nome: props.produto?.nome ?? '',
    preco: props.produto?.preco ?? '',
    estoque: props.produto?.estoque ?? 0,
});

const salvar = () => {
    if (props.produto) {
        form.put(route('produtos.update', props.produto.id));
    } else {
        form.post(route('produtos.store'));
    }
};
</script>

<template>
    <Head :title="produto ? 'Editar produto' : 'Novo produto'" />
    <AuthenticatedLayout>
        <div class="mx-auto max-w-xl p-6">
            <h1 class="mb-4 text-xl font-semibold">
                {{ produto ? 'Editar produto' : 'Novo produto' }}
            </h1>

            <form class="space-y-4" @submit.prevent="salvar">
                <div>
                    <label class="mb-1 block">Nome</label>
                    <input v-model="form.nome" class="w-full rounded border p-2" />
                    <p v-if="form.errors.nome" class="mt-1 text-sm text-red-600">{{ form.errors.nome }}</p>
                </div>
                <div>
                    <label class="mb-1 block">Preço</label>
                    <input v-model="form.preco" type="number" step="0.01" min="0" class="w-full rounded border p-2" />
                    <p v-if="form.errors.preco" class="mt-1 text-sm text-red-600">{{ form.errors.preco }}</p>
                </div>
                <div>
                    <label class="mb-1 block">Estoque</label>
                    <input v-model="form.estoque" type="number" min="0" class="w-full rounded border p-2" />
                    <p v-if="form.errors.estoque" class="mt-1 text-sm text-red-600">{{ form.errors.estoque }}</p>
                </div>

                <div class="flex gap-3">
                    <button
                        type="submit"
                        :disabled="form.processing"
                        class="rounded bg-gray-800 px-4 py-2 text-white disabled:opacity-50"
                    >
                        Salvar
                    </button>
                    <Link :href="route('produtos.index')" class="px-4 py-2 underline">Voltar</Link>
                </div>
            </form>
        </div>
    </AuthenticatedLayout>
</template>
