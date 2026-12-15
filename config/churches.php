<?php
// Slug => church setup. groups = null means members type group/cell themselves.
return [
 'ajah-mega' => ['name'=>'Christ Embassy Ajah Mega Church','group_label'=>'Group','cell_label'=>'Church / Cell','groups'=>[
  // Mega Church groups and their churches
  'Ajah Group'=>['CE Addo Badore','CE Okeira Nla','CE Ajah Language Churches 1&2'],
  'Ajiwe Group'=>['CE Thomas Estate','CE Alaguntan','CE Ilaje','CE Atlantic Estate','CE Alasia Nlanlan','CE Owonikoko','CE Abraham Adesanya','CE Ilaje Language Church'],
  'Ogombo Group'=>['CE Ogombo 2','CE Ogombo Central','CE Newtown','CE Thera Annex'],
  'Owode-Badore Group'=>['CE Seaside','CE Langbasa','CE Badore'],
  // Christ Embassy Ajah cell groups and their cells
  'Pearl Women Group'=>['Pearl 1 Cell 2','Pearl Professionals'],
  'Greater Lights Group'=>['Greater Lights 1','Greater Lights 2','Greater Lights 3','Greater Lights 4'],
  'Royal Diadem Women Group'=>['Diadem 1','Diadem 2','Beacon Cell'],
  'Audacious Strategic Group'=>['Virtue & Glory','Triumphant Cell','Strategic Professionals','Praise Cell','First Flight'],
  'Men Fellowship Group'=>['Men Fellowship 1','Men Fellowship 2','Integrity Men Fellowship'],
  'Mighty Men Haven'=>['Prevailed Haven','Triumphant Haven','Charis Haven','Haven: Soldier of Christ'],
  'The Prolific Group (TPG)'=>['The Empowered Cell','Virtue','The Aheadship Cell','Excellent Cell (Incubation)'],
  'Professional House of Grace Group'=>['Professionals 4','Prof 4 Phronesis','Prof 4 Pleroma','Prof 4 Zoe','Royal Dynasty Spring Cell','Royal Dynasty Cell 2'],
  'Ezer Kenegdo Cell'=>['Ezer Kenegdo Cell'],
  'Sunrise Church'=>['Triumphant Cell','Victory Cell','Charisma Cell','Professionals Cell','Pearl Cell','Zion Cell'],
  'Not in a Group'=>[]],
  // Registration toggle: which groups belong to which tab. 'extra' = an extra option added to the end of every cell/church dropdown in that tab
  'sections'=>[
   'ajah'=>['label'=>'Christ Embassy Ajah','extra'=>'Not in a Cell','groups'=>['Pearl Women Group','Greater Lights Group','Royal Diadem Women Group','Audacious Strategic Group','Men Fellowship Group','Mighty Men Haven','The Prolific Group (TPG)','Professional House of Grace Group','Ezer Kenegdo Cell','Sunrise Church','Not in a Group']],
   'mega'=>['label'=>'Christ Embassy Ajah-Mega','extra'=>'Member','groups'=>['Ajah Group','Ajiwe Group','Ogombo Group','Owode-Badore Group']]]],
];
