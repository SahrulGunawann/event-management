<?php


namespace Google\Service\SemanticTile\Resource;

use Google\Service\SemanticTile\TerrainTile;


class Terraintiles extends \Google\Service\Resource
{
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], TerrainTile::class);
  }
}


class_alias(Terraintiles::class, 'Google_Service_SemanticTile_Resource_Terraintiles');
