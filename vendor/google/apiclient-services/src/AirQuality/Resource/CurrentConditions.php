<?php


namespace Google\Service\AirQuality\Resource;

use Google\Service\AirQuality\LookupCurrentConditionsRequest;
use Google\Service\AirQuality\LookupCurrentConditionsResponse;


class CurrentConditions extends \Google\Service\Resource
{
  
  public function lookup(LookupCurrentConditionsRequest $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('lookup', [$params], LookupCurrentConditionsResponse::class);
  }
}


class_alias(CurrentConditions::class, 'Google_Service_AirQuality_Resource_CurrentConditions');
