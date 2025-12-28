<?php


namespace Google\Service\AndroidManagement\Resource;

use Google\Service\AndroidManagement\ListMigrationTokensResponse;
use Google\Service\AndroidManagement\MigrationToken;


class EnterprisesMigrationTokens extends \Google\Service\Resource
{
  
  public function create($parent, MigrationToken $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], MigrationToken::class);
  }
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], MigrationToken::class);
  }
  
  public function listEnterprisesMigrationTokens($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListMigrationTokensResponse::class);
  }
}


class_alias(EnterprisesMigrationTokens::class, 'Google_Service_AndroidManagement_Resource_EnterprisesMigrationTokens');
