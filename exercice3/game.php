<?php

require 'Character.php';
require 'Weapon.php';


$ragnar = new Character('Ragnar');


$sword = new Weapon('Sword', 10);
$ragnar->setWeapon($sword);


echo $ragnar->getName();
echo $ragnar->getWeapon()->getName();
echo $ragnar->getWeapon()->getDamages();


echo $ragnar->fight();