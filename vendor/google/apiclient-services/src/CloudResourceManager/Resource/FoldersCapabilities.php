<?php


namespace Google\Service\CloudResourceManager\Resource;

use Google\Service\CloudResourceManager\Capability;
use Google\Service\CloudResourceManager\Operation;


class FoldersCapabilities extends \Google\Service\Resource
{
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Capability::class);
  }
  
  public function patch($name, Capability $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], Operation::class);
  }
}


class_alias(FoldersCapabilities::class, 'Google_Service_CloudResourceManager_Resource_FoldersCapabilities');
