<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';
import { route } from 'ziggy-js';
import TextInput from './Components/TextInput.vue';

const props = defineProps<{
    user: any
}>();

const form = useForm({
    nome: props.user.nome,
    email: props.user.email,
    senha: '',
});

const submit = () => {
    form.put(route('users.update', props.user.id));
};
</script>

<template>
    <head title = 'Update'></head>

    <h1 class = "title">Update de conta existente</h1>
    <div class = "w-2/4 mx-auto"></div>
    <form @submit.prevent="submit">

        <TextInput nome = "nome" type = "text" v-model = "form.nome" :message="form.errors.nome"/>
        <TextInput nome = "email" type = "email" v-model = "form.email" :message="form.errors.email"/>
        <TextInput nome = "senha" type = "password" v-model = "form.senha" :message="form.errors.senha" />
        <div>
            <button class = "primary-btn">Modificar</button>
        </div>

    </form>

</template>
