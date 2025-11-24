CREATE OR REPLACE VIEW public.ventasxall
 AS
 SELECT date(dnv.created_at) AS fecha,
    sum(dnv.cantidad::double precision * dnv.precio) AS monto
   FROM detalle_nota_venta dnv
  WHERE date_trunc('month'::text, dnv.created_at) = date_trunc('month'::text, CURRENT_DATE::timestamp with time zone)
  GROUP BY (date(dnv.created_at))
  ORDER BY (date(dnv.created_at));

ALTER TABLE public.ventasxall
    OWNER TO postgres;
	
	
CREATE OR REPLACE VIEW public.ventasxanio
 AS
 SELECT date_part('year'::text, dnv.created_at) AS anual,
    sum(dnv.cantidad::double precision * dnv.precio) AS monto
   FROM detalle_nota_venta dnv
  GROUP BY (date_part('year'::text, dnv.created_at))
  ORDER BY (date_part('year'::text, dnv.created_at));

ALTER TABLE public.ventasxanio
    OWNER TO postgres;
	
CREATE OR REPLACE VIEW public.ventasxmes
 AS
 SELECT to_char(dnv.created_at, 'YYYY-MM'::text) AS mes,
    sum(dnv.cantidad::double precision * dnv.precio) AS monto
   FROM detalle_nota_venta dnv
  WHERE date_part('year'::text, dnv.created_at) = date_part('year'::text, CURRENT_DATE)
  GROUP BY (to_char(dnv.created_at, 'YYYY-MM'::text))
  ORDER BY (to_char(dnv.created_at, 'YYYY-MM'::text));

ALTER TABLE public.ventasxmes
    OWNER TO postgres;


CREATE OR REPLACE VIEW public.productos_vendidos
 AS
 SELECT p.id AS producto_id,
    p.nombre AS producto_nombre,
    sum(dnv.cantidad::double precision * dnv.precio) AS monto
   FROM detalle_nota_venta dnv
     JOIN producto_almacens pa ON dnv.producto_almacen_id = pa.id
     JOIN producto p ON pa.producto_id = p.id
  GROUP BY p.id, p.nombre
  ORDER BY (sum(dnv.cantidad::double precision * dnv.precio)) DESC;

ALTER TABLE public.productos_vendidos
    OWNER TO postgres;


CREATE OR REPLACE VIEW public.productos_vendidos_cantidad
 AS
 SELECT p.id AS producto_id,
    p.nombre AS producto_nombre,
    sum(dnv.cantidad) AS cantidad
   FROM detalle_nota_venta dnv
     JOIN producto_almacens pa ON dnv.producto_almacen_id = pa.id
     JOIN producto p ON pa.producto_id = p.id
  GROUP BY p.id, p.nombre
  ORDER BY (sum(dnv.cantidad)) DESC;

ALTER TABLE public.productos_vendidos_cantidad
    OWNER TO postgres;

