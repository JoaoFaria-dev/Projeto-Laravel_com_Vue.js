<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';
import { route } from 'ziggy-js';
import TextInput from './Components/TextInput.vue';

const form = useForm({
    nome: null,
    email: null,
    senha: null,
    senha_confirmation: null,
    avatar: null,
    preview: '',
});

const change = (e:any) => {
    form.avatar = e.target.files[0];
    form.preview = URL.createObjectURL(e.target.files[0]);}


const submit = () => {
    form.post(route('registro'), {
        onError: (errors) => {
            if(errors.email){
                form.reset("senha", "senha_confirmation", "email")
            }
            if(errors.senha){
                form.reset("senha", "senha_confirmation")}
            if(errors.senha && errors.senha.includes("confirmation")){
                console.log("As senhas não batem!");
            }
    }});
};
</script>

<template>
    <Head title = 'Registro'></Head>

    <h1 class = "title">Registro de novas contas</h1>
    <div class = "w-2/4 mx-auto"></div>
    <form @submit.prevent="submit">

        <!-- para foto, não é possível usar o v-model, tem que usar o @input-->

       <div class="grid place-items-center">
        <div
          class="relative w-28 h-28 rounded-full overflow-hidden border border-slate-300">
          <label for="avatar" class="absolute inset-0 grid content-end cursor-pointer">
            <span class="bg-white/70 pb-2 text-center">Avatar</span>
          </label>
          <input type="file" @input="change" id="avatar" hidden />

          <img
            class="object-cover w-28 h-28"
            :src="form.preview ? form.preview :
            '/storage/avatars/download.jpg'"
          />
        </div>

        <p class="error mt-2">{{ form.errors.avatar }}</p>
      </div>


        <TextInput nome="nome" type="text" v-model = "form.nome" :message="form.errors.nome"/>

        <TextInput nome="email" type="email" v-model = "form.email" :message="form.errors.email"/>

        <TextInput nome="senha" type="password" v-model = "form.senha" :message="form.errors.senha"/>

        <TextInput nome="senha confirmation" type = "password" v-model = "form.senha_confirmation"/>

        <div>
            <p class = "text-slate-600 mb-2" >Já tem conta?
                <a :href="route('login')" class = "text-link">Login</a>
            </p>
            <button class="primary-btn" :disabled="form.processing">
                Enviar Registro
            </button>
        </div>
    </form>
</template>
