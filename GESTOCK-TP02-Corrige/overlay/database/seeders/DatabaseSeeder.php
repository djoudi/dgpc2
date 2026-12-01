<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\{Article,Category};
class DatabaseSeeder extends Seeder { public function run():void {
 $names=['Protection','Intervention','Secours','Médical','Pièces de rechange'];$ids=[];foreach($names as $i=>$name){$ids[]=Category::updateOrCreate(['code'=>sprintf('CAT-%03d',$i+1)],['name'=>$name])->id;}
 $rows=[['Casque de protection',0,'U',4500,10],['Gants de protection',0,'PAIRE',1200,20],['Extincteur 6 kg',1,'U',8500,5],['Tuyau incendie 20 m',1,'U',12000,5],['Lampe torche',1,'U',3500,10],['Trousse de secours',2,'U',6500,10],['Compresses stériles',3,'BOITE',850,30],['Masque de protection',0,'U',450,50],['Filtre à huile',4,'PCE',2800,10],['Batterie 12V',4,'U',18000,5]];
 foreach($rows as $i=>[$name,$cat,$unit,$price,$threshold]) Article::updateOrCreate(['reference'=>sprintf('ART-%03d',$i+1)],['designation'=>$name,'category_id'=>$ids[$cat],'unit'=>$unit,'unit_price'=>$price,'alert_threshold'=>$threshold,'is_active'=>$i<8]);
 }}