<?php


namespace Google\Service\Dfareporting\Resource;

use Google\Service\Dfareporting\Account;
use Google\Service\Dfareporting\AccountsListResponse;


class Accounts extends \Google\Service\Resource
{
  
  public function get($profileId, $id, $optParams = [])
  {
    $params = ['profileId' => $profileId, 'id' => $id];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Account::class);
  }
  
  public function listAccounts($profileId, $optParams = [])
  {
    $params = ['profileId' => $profileId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], AccountsListResponse::class);
  }
  
  public function patch($profileId, $id, Account $postBody, $optParams = [])
  {
    $params = ['profileId' => $profileId, 'id' => $id, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], Account::class);
  }
  
  public function update($profileId, Account $postBody, $optParams = [])
  {
    $params = ['profileId' => $profileId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('update', [$params], Account::class);
  }
}


class_alias(Accounts::class, 'Google_Service_Dfareporting_Resource_Accounts');
