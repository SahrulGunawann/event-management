<?php


namespace Google\Service\CloudResourceManager\Resource;

use Google\Service\CloudResourceManager\CloudresourcemanagerEmpty;
use Google\Service\CloudResourceManager\Lien;
use Google\Service\CloudResourceManager\ListLiensResponse;


class Liens extends \Google\Service\Resource
{
  
  public function create(Lien $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], Lien::class);
  }
  
  public function delete($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], CloudresourcemanagerEmpty::class);
  }
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Lien::class);
  }
  
  public function listLiens($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListLiensResponse::class);
  }
}


class_alias(Liens::class, 'Google_Service_CloudResourceManager_Resource_Liens');
