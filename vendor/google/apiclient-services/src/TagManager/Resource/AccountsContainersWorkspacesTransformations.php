<?php


namespace Google\Service\TagManager\Resource;

use Google\Service\TagManager\ListTransformationsResponse;
use Google\Service\TagManager\RevertTransformationResponse;
use Google\Service\TagManager\Transformation;


class AccountsContainersWorkspacesTransformations extends \Google\Service\Resource
{
  
  public function create($parent, Transformation $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], Transformation::class);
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
    return $this->call('get', [$params], Transformation::class);
  }
  
  public function listAccountsContainersWorkspacesTransformations($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListTransformationsResponse::class);
  }
  
  public function revert($path, $optParams = [])
  {
    $params = ['path' => $path];
    $params = array_merge($params, $optParams);
    return $this->call('revert', [$params], RevertTransformationResponse::class);
  }
  
  public function update($path, Transformation $postBody, $optParams = [])
  {
    $params = ['path' => $path, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('update', [$params], Transformation::class);
  }
}


class_alias(AccountsContainersWorkspacesTransformations::class, 'Google_Service_TagManager_Resource_AccountsContainersWorkspacesTransformations');
