<?php


namespace Google\Service\CloudResourceManager\Resource;

use Google\Service\CloudResourceManager\EffectiveTagBindingCollection;


class LocationsEffectiveTagBindingCollections extends \Google\Service\Resource
{
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], EffectiveTagBindingCollection::class);
  }
}


class_alias(LocationsEffectiveTagBindingCollections::class, 'Google_Service_CloudResourceManager_Resource_LocationsEffectiveTagBindingCollections');
