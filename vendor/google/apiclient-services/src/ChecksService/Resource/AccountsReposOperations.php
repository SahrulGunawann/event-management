<?php


namespace Google\Service\ChecksService\Resource;

use Google\Service\ChecksService\Operation;


class AccountsReposOperations extends \Google\Service\Resource
{
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Operation::class);
  }
}


class_alias(AccountsReposOperations::class, 'Google_Service_ChecksService_Resource_AccountsReposOperations');
