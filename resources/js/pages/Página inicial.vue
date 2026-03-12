<script setup lang = "ts">
import { router } from '@inertiajs/vue3';
import { throttle } from 'lodash';
import { ref, watch } from 'vue';
import { route } from 'ziggy-js';
import Pagination from './Components/Pagination.vue';


//IMPLEMENTAR O BOTÃO DE DELETAR!!!!


const props = defineProps({
    users: Object,
    searchTerm: String,
    can: Object,
    //O defineProps é a maneira do componente Vue (filho) declarar quais informações ele está pronto para receber de quem o chamou (pai).
    //Imagine que o seu componente é um formulário de contrato: os "Props" são os campos em branco que precisam ser preenchidos por outra pessoa para que o contrato tenha validade.
});

const getDate = (date:any) =>
    new Date(date).toLocaleDateString("pt-br", {
        year: "numeric",
        month: "long",
        day: "numeric"

    })

const search = ref(props.searchTerm)

watch(search, throttle((q) => router.get('/inicio', {search:q}, {preserveState:true}), 1000));

const destroy = (user:any) =>{
    if(confirm("tem certeza que deseja excluir este usuário?")){
        router.delete(route('users.destroy', user))
    }
}

</script>

<template>
    <head :title="` | ${$page.component}`"></head>

    <div>
        <div class="flex justify-end mb-4">
            <div class="w-1/4">
                <input type="search" placeholder="Search" v-model="search">
            </div>
        </div>
        <table>
            <thead>
                <tr class="bg-slate-300" v-if="$page.props.auth.user" >
                    <th>Avatar</th>
                    <th>Nome</th>
                    <th>Email</th>
                    <th>Registro de data</th>
                    <th v-if="can.can_delete">Deletar</th>
                    <th v-if="can.can_edit">Atualizar</th>

                </tr>
            </thead>

            <tbody>
                <tr v-for="user in users?.data" :key="user.id">
                    <td>
                        <img :src="user.avatar ? ('/storage/' + user.avatar) : '/storage/avatars/download.jpg'" class="avatar">
                    </td>
                    <td>{{ user.nome }}</td>
                    <td>{{ user.email }}</td>
                    <td>{{ getDate(user.created_at) }}</td>
                    <td v-if="user.can_delete">
                        <button
                            type="button"
                            @click="destroy(user)"
                            class="text-red-500 hover:underline"
                        >
                            Deletar
                        </button>
                    </td>

                    <td v-if="user.can_edit">
                        <Link
                            :href="route('users.edit', user.id)"
                            class="text-blue-500 hover:underline"
                        >
                            Editar
                        </Link>
                    </td>
                </tr>
            </tbody>
        </table>

    <div>
      <Pagination :paginator="users" />
    </div>
    </div>
</template>
