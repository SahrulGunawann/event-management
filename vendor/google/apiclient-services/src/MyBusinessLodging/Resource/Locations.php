<?php


namespace Google\Service\MyBusinessLodging\Resource;

use Google\Service\MyBusinessLodging\Lodging;


class Locations extends \Google\Service\Resource
{
  
  public function getLodging($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('getLodging', [$params], Lodging::class);
  }
  
  public function updateLodging($name, Lodging $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('updateLodging', [$params], Lodging::class);
  }
}


class_alias(Locations::class, 'Google_Service_MyBusinessLodging_Resource_Locations');
