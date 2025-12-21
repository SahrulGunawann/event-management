<?php


namespace Google\Service\CloudResourceManager\Resource;

use Google\Service\CloudResourceManager\ListTagBindingsResponse;
use Google\Service\CloudResourceManager\Operation;
use Google\Service\CloudResourceManager\TagBinding;


class TagBindings extends \Google\Service\Resource
{
  
  public function create(TagBinding $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], Operation::class);
  }
  
  public function delete($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], Operation::class);
  }
  
  public function listTagBindings($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListTagBindingsResponse::class);
  }
}


class_alias(TagBindings::class, 'Google_Service_CloudResourceManager_Resource_TagBindings');
