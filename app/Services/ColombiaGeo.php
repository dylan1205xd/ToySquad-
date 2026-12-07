<?php
declare(strict_types=1);

namespace App\Services;

/**
 * Cobertura de envíos a nivel nacional: departamento -> ciudades.
 * Para agregar un municipio, solo añádelo a la lista de su departamento.
 * Bogotá D.C. además exige elegir localidad (ver BogotaLocalidades).
 */
final class ColombiaGeo
{
    public const BOGOTA = 'Bogotá D.C.';

    public const DEPARTAMENTOS = [
        'Amazonas' => ['Leticia', 'Puerto Nariño'],
        'Antioquia' => ['Medellín', 'Bello', 'Itagüí', 'Envigado', 'Sabaneta', 'La Estrella', 'Caldas', 'Copacabana', 'Girardota', 'Barbosa', 'Rionegro', 'Marinilla', 'El Retiro', 'La Ceja', 'El Carmen de Viboral', 'Guarne', 'Apartadó', 'Turbo', 'Carepa', 'Chigorodó', 'Necoclí', 'Caucasia', 'Puerto Berrío', 'Santa Fe de Antioquia', 'Sonsón', 'Andes', 'Jardín', 'Jericó', 'Támesis', 'Yarumal', 'Santa Rosa de Osos', 'Segovia', 'Remedios', 'Amagá', 'Fredonia'],
        'Arauca' => ['Arauca', 'Arauquita', 'Saravena', 'Tame', 'Fortul', 'Cravo Norte', 'Puerto Rondón'],
        'Atlántico' => ['Barranquilla', 'Soledad', 'Malambo', 'Sabanalarga', 'Puerto Colombia', 'Baranoa', 'Galapa', 'Sabanagrande', 'Santo Tomás', 'Palmar de Varela', 'Luruaco', 'Repelón'],
        'Bogotá D.C.' => ['Bogotá D.C.'],
        'Bolívar' => ['Cartagena de Indias', 'Magangué', 'Turbaco', 'Arjona', 'El Carmen de Bolívar', 'Mompós', 'San Juan Nepomuceno', 'Mahates', 'Santa Rosa del Sur', 'Clemencia', 'Santa Catalina'],
        'Boyacá' => ['Tunja', 'Duitama', 'Sogamoso', 'Chiquinquirá', 'Paipa', 'Puerto Boyacá', 'Moniquirá', 'Samacá', 'Villa de Leyva', 'Nobsa', 'Tibasosa', 'Garagoa', 'Ramiriquí', 'Soatá'],
        'Caldas' => ['Manizales', 'Villamaría', 'Chinchiná', 'La Dorada', 'Riosucio', 'Anserma', 'Salamina', 'Aguadas', 'Neira', 'Palestina', 'Supía'],
        'Caquetá' => ['Florencia', 'San Vicente del Caguán', 'Puerto Rico', 'Cartagena del Chairá', 'Belén de los Andaquíes', 'El Doncello'],
        'Casanare' => ['Yopal', 'Aguazul', 'Villanueva', 'Tauramena', 'Paz de Ariporo', 'Monterrey', 'Maní'],
        'Cauca' => ['Popayán', 'Santander de Quilichao', 'Puerto Tejada', 'Piendamó', 'Silvia', 'Miranda', 'Guapi', 'Corinto', 'Caloto'],
        'Cesar' => ['Valledupar', 'Aguachica', 'Agustín Codazzi', 'Bosconia', 'Chimichagua', 'La Jagua de Ibirico', 'Curumaní', 'El Copey', 'Pailitas', 'San Alberto'],
        'Chocó' => ['Quibdó', 'Istmina', 'Tadó', 'Acandí', 'Bahía Solano', 'Nuquí', 'Condoto', 'Riosucio'],
        'Córdoba' => ['Montería', 'Cereté', 'Lorica', 'Sahagún', 'Montelíbano', 'Planeta Rica', 'Tierralta', 'Ayapel', 'Puerto Libertador', 'San Pelayo', 'Ciénaga de Oro', 'Chinú'],
        'Cundinamarca' => ['Soacha', 'Chía', 'Zipaquirá', 'Facatativá', 'Fusagasugá', 'Girardot', 'Mosquera', 'Madrid', 'Funza', 'Cajicá', 'Sopó', 'La Calera', 'Cota', 'Tocancipá', 'Gachancipá', 'Tenjo', 'Tabio', 'Villeta', 'Ubaté', 'Sibaté', 'Anapoima', 'Ricaurte', 'Pacho', 'Silvania', 'Guaduas', 'Choachí', 'Nemocón', 'Cogua'],
        'Guainía' => ['Inírida'],
        'Guaviare' => ['San José del Guaviare', 'Calamar', 'El Retorno', 'Miraflores'],
        'Huila' => ['Neiva', 'Pitalito', 'Garzón', 'La Plata', 'Campoalegre', 'Gigante', 'Rivera', 'Aipe', 'Hobo', 'San Agustín', 'Palermo'],
        'La Guajira' => ['Riohacha', 'Maicao', 'Uribia', 'Fonseca', 'San Juan del Cesar', 'Villanueva', 'Albania', 'Dibulla', 'Barrancas', 'Manaure'],
        'Magdalena' => ['Santa Marta', 'Ciénaga', 'Fundación', 'El Banco', 'Aracataca', 'Zona Bananera', 'Plato', 'Pivijay', 'Santa Ana', 'Ariguaní'],
        'Meta' => ['Villavicencio', 'Acacías', 'Granada', 'Puerto López', 'Puerto Gaitán', 'San Martín', 'Cumaral', 'Restrepo', 'La Macarena', 'Guamal'],
        'Nariño' => ['Pasto', 'Tumaco', 'Ipiales', 'Túquerres', 'La Unión', 'Samaniego', 'Sandoná', 'Barbacoas', 'Cumbal', 'Tangua'],
        'Norte de Santander' => ['Cúcuta', 'Ocaña', 'Pamplona', 'Villa del Rosario', 'Los Patios', 'Tibú', 'El Zulia', 'Ábrego', 'Convención', 'Sardinata'],
        'Putumayo' => ['Mocoa', 'Puerto Asís', 'Orito', 'Valle del Guamuez', 'Sibundoy', 'Villagarzón', 'Puerto Leguízamo'],
        'Quindío' => ['Armenia', 'Calarcá', 'Montenegro', 'Quimbaya', 'La Tebaida', 'Circasia', 'Salento', 'Filandia', 'Córdoba', 'Génova', 'Pijao', 'Buenavista'],
        'Risaralda' => ['Pereira', 'Dosquebradas', 'Santa Rosa de Cabal', 'La Virginia', 'Marsella', 'Belén de Umbría', 'Quinchía', 'Apía'],
        'San Andrés y Providencia' => ['San Andrés', 'Providencia'],
        'Santander' => ['Bucaramanga', 'Floridablanca', 'Girón', 'Piedecuesta', 'Barrancabermeja', 'San Gil', 'Socorro', 'Barbosa', 'Málaga', 'Vélez', 'Lebrija', 'Rionegro', 'Puerto Wilches', 'Sabana de Torres'],
        'Sucre' => ['Sincelejo', 'Corozal', 'Sampués', 'San Marcos', 'Tolú', 'Coveñas', 'San Onofre', 'Majagual', 'Sincé'],
        'Tolima' => ['Ibagué', 'Espinal', 'Melgar', 'Honda', 'Líbano', 'Chaparral', 'Mariquita', 'Flandes', 'Guamo', 'Fresno', 'Purificación', 'Lérida'],
        'Valle del Cauca' => ['Cali', 'Palmira', 'Buenaventura', 'Tuluá', 'Cartago', 'Buga', 'Jamundí', 'Yumbo', 'Candelaria', 'Florida', 'Pradera', 'Sevilla', 'Zarzal', 'Roldanillo', 'La Unión', 'Caicedonia', 'Dagua', 'El Cerrito', 'Ginebra', 'Guacarí', 'Vijes', 'Calima'],
        'Vaupés' => ['Mitú'],
        'Vichada' => ['Puerto Carreño', 'La Primavera', 'Santa Rosalía', 'Cumaribo'],
    ];

    public static function ciudades(string $departamento): array
    {
        return self::DEPARTAMENTOS[$departamento] ?? [];
    }

    public static function isValid(string $departamento, string $ciudad): bool
    {
        return in_array($ciudad, self::ciudades($departamento), true);
    }

    public static function requiresLocalidad(string $departamento, string $ciudad): bool
    {
        return $departamento === self::BOGOTA && $ciudad === self::BOGOTA;
    }
}
