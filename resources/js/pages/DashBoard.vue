<template>
    <div>
        <p class = "p-4 bg-green-200">{{ $page.props.flash.message }}</p>
        <h1 class="title">Bem vindo de volta {{ $page.props.auth.user.nome }}</h1>
    </div>
</template>
