<?php


namespace Google\Service\CloudResourceManager\Resource;

use Google\Service\CloudResourceManager\Operation;
use Google\Service\CloudResourceManager\TagBindingCollection;


class LocationsTagBindingCollections extends \Google\Service\Resource
{
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], TagBindingCollection::class);
  }
  
  public function patch($name, TagBindingCollection $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], Operation::class);
  }
}


class_alias(LocationsTagBindingCollections::class, 'Google_Service_CloudResourceManager_Resource_LocationsTagBindingCollections');
