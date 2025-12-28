<?php


namespace Google\Service\Directory\Resource;


class TwoStepVerification extends \Google\Service\Resource
{
  
  public function turnOff($userKey, $optParams = [])
  {
    $params = ['userKey' => $userKey];
    $params = array_merge($params, $optParams);
    return $this->call('turnOff', [$params]);
  }
}


class_alias(TwoStepVerification::class, 'Google_Service_Directory_Resource_TwoStepVerification');
