<script setup lang = ts >
import { route } from 'ziggy-js';
</script>

<template>
    <Head>
        <meta head-key = "Descrição teste" name="Descrição teste" content="Aprendendo muito">
    </Head>

    <div>
        <header>
            <nav>
                <div class="space-x-6">
                    <Link :href="route('Página inicial')" class = "nav-link" :class="{'bg-slate-700' : $page.component ==='Página inicial'}">Página inicial</Link>
                </div>
                <div v-if="$page.props.auth.user"  class="space-x-6 flex">
                    <img class="avatar" :src="$page.props.auth.user.avatar?'/storage/' + $page.props.auth.user.avatar :
                    ('/storage/avatars/download.jpg')" alt="Avatar">

                    <!-- faz com que somente pessoas cadastradas vejam o dashboard e o logout. -->
                    <Link :href="route('dashBoard')" class = "nav-link" :class="{'bg-slate-700' : $page.component ==='DashBoard'}">Dashboard</Link>

                    <Link :href="route('logout')"
                    method ="post"
                    as="button"
                    type = "button"
                    class = "nav-link">
                    <!-- permite enviar um llink por uma requisição post, delete e etc -->
                    Logout</Link>
                </div>
                <div v-else class="space-x-6">
                    <Link :href="route('registro')" class = "nav-link" :class="{'bg-slate-700' : $page.component ==='Registro'}">Registro</Link>
                    <Link :href="route('login')" class = "nav-link" :class="{'bg-slate-700' : $page.component ==='Login'}">Login</Link>
                </div>
            </nav>
        </header>

        <main class="p-4">
            <slot>

            </slot>
        </main>
    </div>
</template>
