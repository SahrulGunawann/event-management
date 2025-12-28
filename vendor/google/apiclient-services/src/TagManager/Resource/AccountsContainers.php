<?php


namespace Google\Service\TagManager\Resource;

use Google\Service\TagManager\Container;
use Google\Service\TagManager\GetContainerSnippetResponse;
use Google\Service\TagManager\ListContainersResponse;


class AccountsContainers extends \Google\Service\Resource
{
  
  public function combine($path, $optParams = [])
  {
    $params = ['path' => $path];
    $params = array_merge($params, $optParams);
    return $this->call('combine', [$params], Container::class);
  }
  
  public function create($parent, Container $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], Container::class);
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
    return $this->call('get', [$params], Container::class);
  }
  
  public function listAccountsContainers($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListContainersResponse::class);
  }
  
  public function lookup($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('lookup', [$params], Container::class);
  }
  
  public function move_tag_id($path, $optParams = [])
  {
    $params = ['path' => $path];
    $params = array_merge($params, $optParams);
    return $this->call('move_tag_id', [$params], Container::class);
  }
  
  public function snippet($path, $optParams = [])
  {
    $params = ['path' => $path];
    $params = array_merge($params, $optParams);
    return $this->call('snippet', [$params], GetContainerSnippetResponse::class);
  }
  
  public function update($path, Container $postBody, $optParams = [])
  {
    $params = ['path' => $path, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('update', [$params], Container::class);
  }
}


class_alias(AccountsContainers::class, 'Google_Service_TagManager_Resource_AccountsContainers');
