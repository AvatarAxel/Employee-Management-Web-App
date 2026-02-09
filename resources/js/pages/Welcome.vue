<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { login, register } from '@/routes';
import employees from '@/routes/employees';

withDefaults(
    defineProps<{
        canRegister: boolean;
    }>(),
    {
        canRegister: true,
    },
);
</script>

<template>

    <Head title="Patito S.A. de C.V.">
        <link rel="preconnect" href="https://rsms.me/" />
        <link rel="stylesheet" href="https://rsms.me/inter/inter.css" />
    </Head>
    <div
        class="flex min-h-screen flex-col items-center bg-[#FDFDFC] p-6 text-[#1b1b18] lg:justify-center lg:p-8 dark:bg-[#0a0a0a]">
        <header class="mb-6 w-full max-w-[335px] text-sm not-has-[nav]:hidden lg:max-w-4xl">
            <nav class="flex items-center justify-end gap-4">
                <Link v-if="$page.props.auth.user" :href="employees.index().url"
                    class="inline-block rounded-sm border border-[#19140035] px-5 py-1.5 text-sm leading-normal text-[#1b1b18] hover:border-[#1915014a] dark:border-[#3E3E3A] dark:text-[#EDEDEC] dark:hover:border-[#62605b]">
                    Pagina de Inicio
                </Link>
                <template v-else>
                    <Link :href="login()"
                        class="inline-block rounded-sm border border-transparent px-5 py-1.5 text-sm leading-normal text-[#1b1b18] hover:border-[#19140035] dark:text-[#EDEDEC] dark:hover:border-[#3E3E3A]">
                        Ingresar
                    </Link>
                    <Link v-if="canRegister" :href="register()"
                        class="inline-block rounded-sm border border-[#19140035] px-5 py-1.5 text-sm leading-normal text-[#1b1b18] hover:border-[#1915014a] dark:border-[#3E3E3A] dark:text-[#EDEDEC] dark:hover:border-[#62605b]">
                        Registrarse
                    </Link>
                </template>
            </nav>
        </header>
        <div
            class="flex w-full items-center justify-center opacity-100 transition-opacity duration-750 lg:grow starting:opacity-0">
            <main
                class="flex w-full max-w-[335px] flex-col-reverse overflow-hidden rounded-lg lg:max-w-4xl lg:flex-row">
                <div
                    class="flex-1 rounded-br-lg rounded-bl-lg bg-white p-6 pb-12 text-[13px] leading-[20px] shadow-[inset_0px_0px_0px_1px_rgba(26,26,0,0.16)] lg:rounded-tl-lg lg:rounded-br-none lg:p-20 dark:bg-[#161615] dark:text-[#EDEDEC] dark:shadow-[inset_0px_0px_0px_1px_#fffaed2d]">
                    <h1 class="mb-1 text-lg font-medium flex items-center gap-2">
                        <svg width="30px" height="30px" viewBox="-2.4 -2.4 28.80 28.80" fill="none"
                            xmlns="http://www.w3.org/2000/svg" stroke="#ffffff" stroke-width="0.00024000000000000003">
                            <g id="SVGRepo_bgCarrier" stroke-width="0">
                                <path transform="translate(-2.4, -2.4), scale(1.7999999999999998)" fill="#000000"
                                    d="M9.166.33a2.25 2.25 0 00-2.332 0l-5.25 3.182A2.25 2.25 0 00.5 5.436v5.128a2.25 2.25 0 001.084 1.924l5.25 3.182a2.25 2.25 0 002.332 0l5.25-3.182a2.25 2.25 0 001.084-1.924V5.436a2.25 2.25 0 00-1.084-1.924L9.166.33z"
                                    strokewidth="0"></path>
                            </g>
                            <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                            <g id="SVGRepo_iconCarrier">
                                <path fill-rule="evenodd" clip-rule="evenodd"
                                    d="M2.55276 10.1056L4.14346 9.31022C4.09426 9.08936 4.05724 8.86391 4.03314 8.63462L2.55276 7.89443C2.05878 7.64744 1.85856 7.04676 2.10555 6.55279C2.35254 6.05881 2.95321 5.85858 3.44719 6.10557L4.1944 6.47918C4.86768 3.90191 7.21172 2 9.99998 2C13.3137 2 16 4.68629 16 8C16 8.51458 15.9352 9.01402 15.8134 9.49063L20.7165 8.04103L22 7.66156V9V14.162C22 18.5639 18.1626 22 13.5988 22H10.7336C7.48891 22 4.7683 19.4321 5.01522 16.2382C5.1142 14.958 5.68894 13.8022 6.57522 12.9272C5.90532 12.4607 5.33504 11.8611 4.90272 11.1667L3.44719 11.8944C2.95321 12.1414 2.35254 11.9412 2.10555 11.4472C1.85856 10.9532 2.05878 10.3526 2.55276 10.1056ZM9.99998 4C7.99337 4 6.33186 5.47755 6.04407 7.40402L7.44719 8.10557C7.78597 8.27497 7.99997 8.62123 7.99997 9C7.99997 9.37877 7.78597 9.72503 7.44719 9.89443L6.70347 10.2663C7.42479 11.3135 8.63222 12 9.99998 12C12.2091 12 14 10.2091 14 8C14 5.79086 12.2091 4 9.99998 4ZM14.505 11.963C13.4055 13.212 11.7948 14 9.99998 14C9.52774 14 9.06825 13.9454 8.62747 13.8423C7.68217 14.426 7.08837 15.3693 7.00927 16.3924C6.86477 18.2614 8.4843 20 10.7336 20H13.5988C17.2101 20 20 17.3132 20 14.162V10.3384L14.505 11.963ZM11 10.5C11.8284 10.5 12.5 9.82843 12.5 9C12.5 8.17157 11.8284 7.5 11 7.5C10.1715 7.5 9.49997 8.17157 9.49997 9C9.49997 9.82843 10.1715 10.5 11 10.5Z"
                                    fill="#ffffff"></path>
                            </g>
                        </svg> Patito S.A. de C.V.
                    </h1>
                    <p class="mb-2 text-lg text-[#706f6c] dark:text-[#A1A09A]">
                        Sistema de gestión de empleados: <br />Diseñado y desarrollado con el objetivo de optimizar la
                        gestión
                        de empleados de las múltiples sucursales de Patito S.A. de C.V.
                    </p>
                </div>
                <div
                    class="mx-auto relative flex items-center justify-center -mb-px aspect-335/376 w-full shrink-0 overflow-hidden rounded-t-lg bg-[#fff2f2] lg:mb-0 lg:-ml-px lg:aspect-auto lg:w-[438px] lg:rounded-t-none lg:rounded-r-lg dark:bg-[#EDEDED]">

                    <svg height="256px" width="256px" version="1.1" id="Layer_1" xmlns="http://www.w3.org/2000/svg"
                        xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 512 512" xml:space="preserve"
                        fill="#000000">
                        <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                        <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                        <g id="SVGRepo_iconCarrier">
                            <path style="fill:#EDEDED;"
                                d="M512,256c0,141.384-114.616,256-256,256S0,397.384,0,256S114.616,0,256,0S512,114.616,512,256z">
                            </path>
                            <path style="fill:#C6C6C6;"
                                d="M456.348,256c0,110.649-89.699,200.348-200.348,200.348S55.652,366.649,55.652,256 S145.351,55.652,256,55.652S456.348,145.351,456.348,256z">
                            </path>
                            <path style="fill:#969696;"
                                d="M453.789,288.108C438.424,383.494,355.72,456.348,256,456.348 c-110.976,0-200.349-89.373-200.348-200.349c0.001-99.72,72.855-182.422,168.24-197.788C240.75,55.495,256,68.645,256,85.719l0,0 c0,13.703-9.99,25.276-23.512,27.485c-0.401,0.066-0.798,0.141-1.198,0.209c8.031-1.381,16.284-2.109,24.71-2.109 c79.913,0,144.696,64.782,144.696,144.696c0,8.422-0.728,16.673-2.109,24.702c0.068-0.397,0.144-0.791,0.208-1.19 C401.005,265.99,412.578,256,426.281,256l0,0C443.355,256,456.504,271.25,453.789,288.108z">
                            </path>
                            <path style="fill:#EDEDED;"
                                d="M345.043,256c0,49.178-39.866,89.043-89.043,89.043c-7.5,0-14.779-0.938-21.737-2.685 c0.216,0.055,0.427,0.118,0.644,0.171C247.322,345.545,256,356.753,256,369.527c0,17.995-16.836,31.327-34.321,27.074 C158.333,381.192,111.304,324.088,111.304,256s47.028-125.192,110.375-140.601c17.485-4.253,34.321,9.079,34.321,27.074l0,0 c0,12.774-8.68,23.982-21.092,26.997c-0.217,0.052-0.43,0.117-0.647,0.171c6.959-1.746,14.238-2.685,21.739-2.685 C305.178,166.957,345.043,206.822,345.043,256z">
                            </path>
                            <path style="fill:#98C7E5;"
                                d="M512,256c0,141.384-114.615,255.999-255.998,256C114.962,512.001-0.001,397.037,0,255.998 C0.001,125.038,98.339,17.045,225.201,1.834C241.589-0.131,256,12.724,256,29.231v0.5c0,14.044-10.572,25.705-24.514,27.405 c-2.381,0.291-4.744,0.636-7.098,1.008C241.047,55.765,256,68.813,256,85.719l0,0c0,13.703-9.99,25.276-23.512,27.485 c-3.56,0.582-7.073,1.3-10.541,2.137C239.335,111.29,256,124.571,256,142.473l0,0c0,12.774-8.68,23.982-21.092,26.997 c-38.997,9.472-67.951,44.62-67.951,86.53s28.955,77.058,67.951,86.53C247.322,345.545,256,356.753,256,369.527 c0,17.292-15.548,30.269-32.278,27.483v0.079c9.275,5.091,21.182,5.772,32.279,6.018c79.303,1.762,135.504-55.003,146.736-123.734 C404.946,265.852,412.58,256,426.281,256l0,0c16.551,0,29.413,14.33,27.713,30.563c1.594-10.302,2.406-20.853,2.352-31.595 c-0.233-46.172-16.083-88.649-42.541-122.421c-8.634-11.021-7.563-26.789,2.336-36.689l0,0 c11.796-11.796,31.279-10.659,41.561,2.478C491.721,141.796,512,196.53,512,256z">
                            </path>
                            <path style="fill:#FFDB57;"
                                d="M256,456.348L256,456.348c-110.976,0-200.349-89.373-200.348-200.349 c0.001-99.72,72.855-182.422,168.24-197.788C240.75,55.495,256,68.645,256,85.719l0,0c0,13.703-9.99,25.276-23.512,27.485 c-3.56,0.582-7.073,1.3-10.541,2.137C239.335,111.29,256,124.571,256,142.473l0,0c0,12.774-8.68,23.982-21.092,26.997 c-38.997,9.472-67.951,44.62-67.951,86.53s28.955,77.058,67.951,86.53C247.322,345.545,256,356.753,256,369.527 c0,17.292-15.548,30.269-32.278,27.483v0.079c10.377,2.357,21.179,3.607,32.278,3.607V456.348z">
                            </path>
                            <path style="fill:#FF6029;"
                                d="M398.795,279.512C401.005,265.99,412.578,256,426.281,256l0,0c17.074,0,30.224,15.25,27.508,32.108 C438.424,383.494,355.72,456.348,256,456.348c-110.976,0-200.349-89.373-200.348-200.349c0.001-99.72,72.855-182.422,168.24-197.788 C240.75,55.496,256,68.645,256,85.719l0,0c0,13.703-9.99,25.276-23.512,27.485c-68.73,11.231-121.181,70.885-121.184,142.791 c-0.002,80.019,64.679,144.701,144.697,144.7C327.908,400.696,387.564,348.242,398.795,279.512z">
                            </path>
                        </g>
                    </svg>
                    <div
                        class="absolute inset-0 rounded-t-lg shadow-[inset_0px_0px_0px_1px_rgba(26,26,0,0.16)] lg:overflow-hidden lg:rounded-t-none lg:rounded-r-lg dark:shadow-[inset_0px_0px_0px_1px_#fffaed2d]" />
                </div>
            </main>
        </div>
        <div class="hidden h-14.5 lg:block"></div>
    </div>
</template>
