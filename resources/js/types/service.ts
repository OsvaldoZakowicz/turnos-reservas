export type Service = {
	id: number;
	name: string;
	description: string | null;
	duration_minutes: number;
	// llega como string por el cast decimal del modelo
	price: string;
	is_active: boolean;
	created_at: string;
	updated_at: string;
};

// tipo servicio publico reservable
// solo lo que necesito en el frontend
export type PublicService = Pick<
	Service,
	'id' | 'name' | 'description' | 'duration_minutes' | 'price'
>;
