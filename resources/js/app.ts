import { createInertiaApp } from "@inertiajs/vue3";
import { initializeTheme } from "@/composables/useAppearance";
import AppLayout from "@/layouts/AppLayout.vue";
import AuthLayout from "@/layouts/AuthLayout.vue";
import SettingsLayout from "@/layouts/settings/Layout.vue";
import LandingLayout from "@/layouts/LandingLayout.vue";
import { initializeFlashToast } from "@/lib/flashToast";

/**
 * *punto de entrada del frontend
 * arranca Inertia y Vue, deja configurado como se comporta el sistema de paginas
 * laravel no devuelve directamente HTML armado por blade para cada pentalla,
 * devuelve una pagina base unica app.blade.php que carga este archivo, desde
 * ahi Inertia hace de puente.
 */

const appName = import.meta.env.VITE_APP_NAME || "Laravel";

// subcarpetas de resources/js/pages que usare para vistas de cliente
const landingPrefixes = ["bookings/"];

// arranca la aplicacion Inertia, define las opciones: title, layout, ...
void createInertiaApp({
	title: (title) => (title ? `${title} - ${appName}` : appName),
	layout: (name) => {
		console.log("inertia page:", name);
		switch (true) {
			case name === "Welcome" ||
				landingPrefixes.some((prefix) => name.startsWith(prefix)):
				return LandingLayout;
			case name.startsWith("auth/"):
				return AuthLayout;
			case name.startsWith("settings/"):
				return [AppLayout, SettingsLayout];
			default:
				return AppLayout;
		}
	},
	withApp: (app) => {
		app.directive("focus", {
			mounted: (el: HTMLElement, shouldFocus) => {
				if (shouldFocus.value !== false) {
					el.focus();
				}
			},
		});
	},
	progress: {
		color: "#4B5563",
	},
});

// aplica el modo claro u oscuro guardado, para que no haya un parpadeo al abrir la pagina
initializeTheme();

// escucha los mensajes flash que manda el servidor
initializeFlashToast();
