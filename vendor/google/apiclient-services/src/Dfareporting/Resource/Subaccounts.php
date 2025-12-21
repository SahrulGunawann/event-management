<?php


namespace Google\Service\Dfareporting\Resource;

use Google\Service\Dfareporting\Subaccount;
use Google\Service\Dfareporting\SubaccountsListResponse;


class Subaccounts extends \Google\Service\Resource
{
  
  public function get($profileId, $id, $optParams = [])
  {
    $params = ['profileId' => $profileId, 'id' => $id];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Subaccount::class);
  }
  
  public function insert($profileId, Subaccount $postBody, $optParams = [])
  {
    $params = ['profileId' => $profileId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], Subaccount::class);
  }
  
  public function listSubaccounts($profileId, $optParams = [])
  {
    $params = ['profileId' => $profileId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], SubaccountsListResponse::class);
  }
  
  public function patch($profileId, $id, Subaccount $postBody, $optParams = [])
  {
    $params = ['profileId' => $profileId, 'id' => $id, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], Subaccount::class);
  }
  
  public function update($profileId, Subaccount $postBody, $optParams = [])
  {
    $params = ['profileId' => $profileId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('update', [$params], Subaccount::class);
  }
}


class_alias(Subaccounts::class, 'Google_Service_Dfareporting_Resource_Subaccounts');
