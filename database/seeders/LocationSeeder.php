<?php

namespace Database\Seeders;

use App\Models\Province;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class LocationSeeder extends Seeder
{
    private const LOCATIONS = [
        'Niassa' => "Chimbonila, Cuamba, Lago, Lichinga, Majune, Mandimba, Marrupa, Maúa, Mavago, Mecanhelas, Mecula, Metarica, Muembe, N'gauma, Nipepe, Sanga",
        'Cabo Delgado' => 'Ancuabe, Balama, Chiúre, Ibo, Macomia, Mecúfi, Meluco, Metuge, Mocímboa da Praia, Montepuez, Mueda, Muidumbe, Namuno, Nangade, Palma, Pemba, Quissanga',
        'Nampula' => 'Angoche, Eráti, Ilha de Moçambique, Lalaua, Larde, Liúpo, Malema, Meconta, Mecubúri, Memba, Mogincual, Mogovolas, Moma, Monapo, Mossuril, Muecate, Murrupula, Nacala-a-Velha, Nacala Porto, Nacarôa, Nampula, Rapale, Ribáue',
        'Zambézia' => 'Alto Molócue, Chinde, Derre, Gilé, Gurué, Ile, Inhassunge, Luabo, Lugela, Maganja da Costa, Milange, Mocuba, Mocubela, Molumbo, Mopeia, Morrumbala, Mulevala, Namacurra, Namarroi, Nicoadala, Pebane, Quelimane',
        'Tete' => 'Angónia, Cahora-Bassa, Changara, Chifunde, Chiuta, Dôa, Macanga, Magoé, Marara, Marávia, Moatize, Mutarara, Tete, Tsangano, Zumbo',
        'Manica' => 'Bárue, Chimoio, Gondola, Guro, Macate, Machaze, Macossa, Manica, Mossurize, Sussundenga, Tambara, Vanduzi',
        'Sofala' => 'Beira, Búzi, Caia, Chemba, Cheringoma, Chibabava, Dondo, Gorongosa, Machanga, Maringué, Marromeu, Muanza, Nhamatanda',
        'Inhambane' => 'Funhalouro, Govuro, Homoíne, Inhambane, Inharrime, Inhassoro, Jangamo, Mabote, Massinga, Maxixe, Morrumbene, Panda, Vilanculos, Zavala',
        'Gaza' => 'Bilene, Chibuto, Chicualacuala, Chigubo, Chókwè, Chongoene, Guijá, Limpopo, Mabalane, Manjacaze, Mapai, Massangena, Massingir, Xai-Xai',
        'Maputo' => 'Boane, Magude, Manhiça, Marracuene, Matola, Matutuíne, Moamba, Namaacha',
        'Cidade de Maputo' => 'KaMpfumo, Nlhamankulu, KaMaxaquene, KaMavota, KaMubukwana, KaTembe, KaNyaka',
    ];

    public function run(): void
    {
        foreach (self::LOCATIONS as $provinceName => $districts) {
            $province = Province::updateOrCreate(
                ['slug' => Str::slug($provinceName)],
                ['name' => $provinceName],
            );

            foreach (explode(', ', $districts) as $name) {
                $province->districts()->updateOrCreate(
                    ['slug' => Str::slug($name)],
                    ['name' => $name],
                );
            }
        }
    }
}