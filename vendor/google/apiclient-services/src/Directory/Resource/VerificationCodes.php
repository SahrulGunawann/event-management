<?php


namespace Google\Service\Directory\Resource;

use Google\Service\Directory\VerificationCodes as VerificationCodesModel;


class VerificationCodes extends \Google\Service\Resource
{
  
  public function generate($userKey, $optParams = [])
  {
    $params = ['userKey' => $userKey];
    $params = array_merge($params, $optParams);
    return $this->call('generate', [$params]);
  }
  
  public function invalidate($userKey, $optParams = [])
  {
    $params = ['userKey' => $userKey];
    $params = array_merge($params, $optParams);
    return $this->call('invalidate', [$params]);
  }
  
  public function listVerificationCodes($userKey, $optParams = [])
  {
    $params = ['userKey' => $userKey];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], VerificationCodesModel::class);
  }
}


class_alias(VerificationCodes::class, 'Google_Service_Directory_Resource_VerificationCodes');
