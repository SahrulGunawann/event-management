<?php


namespace Google\Service\TagManager\Resource;

use Google\Service\TagManager\CreateBuiltInVariableResponse;
use Google\Service\TagManager\ListEnabledBuiltInVariablesResponse;
use Google\Service\TagManager\RevertBuiltInVariableResponse;


class AccountsContainersWorkspacesBuiltInVariables extends \Google\Service\Resource
{
  
  public function create($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], CreateBuiltInVariableResponse::class);
  }
  
  public function delete($path, $optParams = [])
  {
    $params = ['path' => $path];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params]);
  }
  
  public function listAccountsContainersWorkspacesBuiltInVariables($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListEnabledBuiltInVariablesResponse::class);
  }
  
  public function revert($path, $optParams = [])
  {
    $params = ['path' => $path];
    $params = array_merge($params, $optParams);
    return $this->call('revert', [$params], RevertBuiltInVariableResponse::class);
  }
}


class_alias(AccountsContainersWorkspacesBuiltInVariables::class, 'Google_Service_TagManager_Resource_AccountsContainersWorkspacesBuiltInVariables');
