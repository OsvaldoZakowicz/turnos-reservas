<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import UserMenuContent from '@/components/UserMenuContent.vue';
import {
	DropdownMenu,
	DropdownMenuContent,
	DropdownMenuTrigger,
} from '@/components/ui/dropdown-menu';
import { dashboard, login, register } from '@/routes';

defineProps<{
	canRegister: boolean;
}>();

const page = usePage();
const user = computed(() => page.props.auth.user);
const isAdmin = computed(() => user.value?.role === 'admin');

const ghost =
	'text-sm font-medium text-cream-muted transition-colors hover:text-gold';
const outlined =
	'border border-white/20 px-5 py-2.5 text-sm font-medium uppercase tracking-wider text-cream transition-colors hover:border-gold hover:text-gold';
</script>

<template>
	<div class="flex flex-wrap items-center gap-3">
		<template v-if="user">
			<Link v-if="isAdmin" :href="dashboard()" :class="outlined">
				Dashboard
			</Link>

			<DropdownMenu v-else>
				<DropdownMenuTrigger as-child>
					<button type="button" :class="outlined">
						{{ user.name }}
					</button>
				</DropdownMenuTrigger>
				<!-- tema oscuro forzado porque el menu se renderiza fuera de la landing -->
				<DropdownMenuContent align="end" class="dark w-56">
					<UserMenuContent :user="user" />
				</DropdownMenuContent>
			</DropdownMenu>
		</template>

		<template v-else>
			<Link :href="login()" :class="ghost">Iniciar sesión</Link>
			<Link v-if="canRegister" :href="register()" :class="outlined">
				Registrarse
			</Link>
		</template>
	</div>
</template>
