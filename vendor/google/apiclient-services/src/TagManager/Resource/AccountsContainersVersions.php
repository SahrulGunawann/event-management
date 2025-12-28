<?php


namespace Google\Service\TagManager\Resource;

use Google\Service\TagManager\ContainerVersion;
use Google\Service\TagManager\PublishContainerVersionResponse;


class AccountsContainersVersions extends \Google\Service\Resource
{
  
  public function delete($path, $optParams = [])
  {
    $params = ['path' => $path];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params]);
  }
  
  public function get($path, $optParams = [])
  {
    $params = ['path' => $path];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], ContainerVersion::class);
  }
  
  public function live($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('live', [$params], ContainerVersion::class);
  }
  
  public function publish($path, $optParams = [])
  {
    $params = ['path' => $path];
    $params = array_merge($params, $optParams);
    return $this->call('publish', [$params], PublishContainerVersionResponse::class);
  }
  
  public function set_latest($path, $optParams = [])
  {
    $params = ['path' => $path];
    $params = array_merge($params, $optParams);
    return $this->call('set_latest', [$params], ContainerVersion::class);
  }
  
  public function undelete($path, $optParams = [])
  {
    $params = ['path' => $path];
    $params = array_merge($params, $optParams);
    return $this->call('undelete', [$params], ContainerVersion::class);
  }
  
  public function update($path, ContainerVersion $postBody, $optParams = [])
  {
    $params = ['path' => $path, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('update', [$params], ContainerVersion::class);
  }
}


class_alias(AccountsContainersVersions::class, 'Google_Service_TagManager_Resource_AccountsContainersVersions');
