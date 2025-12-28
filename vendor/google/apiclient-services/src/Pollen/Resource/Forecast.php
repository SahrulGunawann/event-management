<?php


namespace Google\Service\Pollen\Resource;

use Google\Service\Pollen\LookupForecastResponse;


class Forecast extends \Google\Service\Resource
{
  
  public function lookup($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('lookup', [$params], LookupForecastResponse::class);
  }
}


class_alias(Forecast::class, 'Google_Service_Pollen_Resource_Forecast');
