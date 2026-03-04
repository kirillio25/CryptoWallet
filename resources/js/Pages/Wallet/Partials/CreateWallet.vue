<script setup>
import { ref } from 'vue';
import { useForm } from '@inertiajs/vue3';
import FormSection from '@/Components/FormSection.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import ActionMessage from '@/Components/ActionMessage.vue';

const form = useForm({}); // пустая форма, пока только для обработки запроса
const walletCreated = ref(false);

const createWallet = () => {
    form.post(route('wallet.create'), {
        onSuccess: () => {
            walletCreated.value = true;
        },
        onError: () => {
            walletCreated.value = false;
        },
    });
};
</script>

<template>
    <FormSection @submitted="createWallet">
        <template #title>
            Создать кошелек
        </template>

        <template #description>
            Нажмите кнопку ниже, чтобы создать новый крипто-кошелек для вашего аккаунта.
        </template>

        <template #form>
            <!-- Здесь можно добавить поля, если потребуется -->
        </template>

        <template #actions>
            <ActionMessage :on="walletCreated" class="me-3">
                Кошелек успешно создан!
            </ActionMessage>

            <PrimaryButton :href="route('wallet.create')" :class="{ 'opacity-25': form.processing }" :disabled="form.processing">
                Создать кошелек
            </PrimaryButton>
        </template>
    </FormSection>
</template>