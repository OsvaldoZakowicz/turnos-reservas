const currency = new Intl.NumberFormat('es-AR', {
	style: 'currency',
	currency: 'ARS',
});

// el decimal llega como string desde laravel
export const formatPrice = (value: string | number): string =>
	currency.format(Number(value));

export const formatDuration = (minutes: number): string => {
	const hours = Math.floor(minutes / 60);
	const rest = minutes % 60;

	if (hours === 0) {
		return `${minutes} min`;
	}

	return rest === 0 ? `${hours} h` : `${hours} h ${rest} min`;
};
