<?php


namespace Google\Service\AdSenseHost\Resource;

use Google\Service\AdSenseHost\AdCode;
use Google\Service\AdSenseHost\AdUnit;
use Google\Service\AdSenseHost\AdUnits;


class AccountsAdunits extends \Google\Service\Resource
{
  
  public function delete($accountId, $adClientId, $adUnitId, $optParams = [])
  {
    $params = ['accountId' => $accountId, 'adClientId' => $adClientId, 'adUnitId' => $adUnitId];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], AdUnit::class);
  }
  
  public function get($accountId, $adClientId, $adUnitId, $optParams = [])
  {
    $params = ['accountId' => $accountId, 'adClientId' => $adClientId, 'adUnitId' => $adUnitId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], AdUnit::class);
  }
  
  public function getAdCode($accountId, $adClientId, $adUnitId, $optParams = [])
  {
    $params = ['accountId' => $accountId, 'adClientId' => $adClientId, 'adUnitId' => $adUnitId];
    $params = array_merge($params, $optParams);
    return $this->call('getAdCode', [$params], AdCode::class);
  }
  
  public function insert($accountId, $adClientId, AdUnit $postBody, $optParams = [])
  {
    $params = ['accountId' => $accountId, 'adClientId' => $adClientId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], AdUnit::class);
  }
  
  public function listAccountsAdunits($accountId, $adClientId, $optParams = [])
  {
    $params = ['accountId' => $accountId, 'adClientId' => $adClientId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], AdUnits::class);
  }
  
  public function patch($accountId, $adClientId, $adUnitId, AdUnit $postBody, $optParams = [])
  {
    $params = ['accountId' => $accountId, 'adClientId' => $adClientId, 'adUnitId' => $adUnitId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], AdUnit::class);
  }
  
  public function update($accountId, $adClientId, AdUnit $postBody, $optParams = [])
  {
    $params = ['accountId' => $accountId, 'adClientId' => $adClientId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('update', [$params], AdUnit::class);
  }
}


class_alias(AccountsAdunits::class, 'Google_Service_AdSenseHost_Resource_AccountsAdunits');
