<?php


namespace Google\Service\TagManager\Resource;

use Google\Service\TagManager\GtagConfig;
use Google\Service\TagManager\ListGtagConfigResponse;


class AccountsContainersWorkspacesGtagConfig extends \Google\Service\Resource
{
  
  public function create($parent, GtagConfig $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], GtagConfig::class);
  }
  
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
    return $this->call('get', [$params], GtagConfig::class);
  }
  
  public function listAccountsContainersWorkspacesGtagConfig($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListGtagConfigResponse::class);
  }
  
  public function update($path, GtagConfig $postBody, $optParams = [])
  {
    $params = ['path' => $path, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('update', [$params], GtagConfig::class);
  }
}


class_alias(AccountsContainersWorkspacesGtagConfig::class, 'Google_Service_TagManager_Resource_AccountsContainersWorkspacesGtagConfig');
