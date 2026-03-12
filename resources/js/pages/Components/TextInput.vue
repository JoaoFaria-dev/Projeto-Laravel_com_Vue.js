<script setup lang = ts>

const model = defineModel({
    type: null,
    required: true,
});

defineProps({
    nome : {
        type: String,
        required: true
    },
    type: {
        type : String,
        default: "text"

    },
    message:String
}
)

</script>

<template>
    <div>
        <div class = "mb-6">
            <label>{{ nome }}</label>
            <input :type="type" v-model="model" :class="{'ring-red-500' : message}">
            <small class="error" v-if="message">{{ message}}</small>
        </div>

    </div>
</template>
