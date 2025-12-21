<?php


namespace Google\Service\AirQuality\Resource;

use Google\Service\AirQuality\LookupForecastRequest;
use Google\Service\AirQuality\LookupForecastResponse;


class Forecast extends \Google\Service\Resource
{
  
  public function lookup(LookupForecastRequest $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('lookup', [$params], LookupForecastResponse::class);
  }
}


class_alias(Forecast::class, 'Google_Service_AirQuality_Resource_Forecast');
