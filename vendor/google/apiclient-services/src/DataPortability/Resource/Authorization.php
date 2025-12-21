<?php


namespace Google\Service\DataPortability\Resource;

use Google\Service\DataPortability\DataportabilityEmpty;
use Google\Service\DataPortability\ResetAuthorizationRequest;


class Authorization extends \Google\Service\Resource
{
  
  public function reset(ResetAuthorizationRequest $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('reset', [$params], DataportabilityEmpty::class);
  }
}


class_alias(Authorization::class, 'Google_Service_DataPortability_Resource_Authorization');
