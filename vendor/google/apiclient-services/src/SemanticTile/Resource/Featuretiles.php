<?php


namespace Google\Service\SemanticTile\Resource;

use Google\Service\SemanticTile\FeatureTile;


class Featuretiles extends \Google\Service\Resource
{
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], FeatureTile::class);
  }
}


class_alias(Featuretiles::class, 'Google_Service_SemanticTile_Resource_Featuretiles');
