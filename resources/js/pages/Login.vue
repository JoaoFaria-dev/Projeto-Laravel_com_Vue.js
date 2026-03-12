<script setup lang = ts>
import { useForm } from '@inertiajs/vue3';
import { route } from 'ziggy-js';
import TextInput from './Components/TextInput.vue';


const form = useForm({
    email: null,
    senha: null,
    lembrar: null,
});

const submit = () => {
        form.post(route('login'), {
        onError: (errors) => {
            if(errors.email){
                form.reset("senha", "email")
            }
            if(errors.senha){
                form.reset("senha")}

            }
    });
};
</script>

<template>
    <head title = 'Login'></head>

    <h1 class = "title">Login de conta existente</h1>
    <div class = "w-2/4 mx-auto"></div>
    <form @submit.prevent="submit">

        <TextInput nome = "email" type = "email" v-model = "form.email" :message="form.errors.email"/>
        <TextInput nome = "senha" type = "password" v-model = "form.senha" :message="form.errors.senha"/>

        <div class = "flex items-center gap-2">
            <input type="checkbox" v-model="form.lembrar" id="lembrar">
            <label for="lembrar">Lembre de mim</label>
        </div>

        <div>
            <p class = "text-slate-600 mb-2" >Precisa de uma conta?
                <a :href="route('registro')" class="text-link">Registrar</a>
            </p>
            <button class = "primary-btn" v-bind:disabled="form.processing">Login</button>
        </div>

    </form>

</template>
