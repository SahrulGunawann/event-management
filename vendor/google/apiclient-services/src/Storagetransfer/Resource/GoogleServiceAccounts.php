<?php


namespace Google\Service\Storagetransfer\Resource;

use Google\Service\Storagetransfer\GoogleServiceAccount;


class GoogleServiceAccounts extends \Google\Service\Resource
{
  
  public function get($projectId, $optParams = [])
  {
    $params = ['projectId' => $projectId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], GoogleServiceAccount::class);
  }
}


class_alias(GoogleServiceAccounts::class, 'Google_Service_Storagetransfer_Resource_GoogleServiceAccounts');
