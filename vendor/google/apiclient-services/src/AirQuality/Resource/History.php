<?php


namespace Google\Service\AirQuality\Resource;

use Google\Service\AirQuality\LookupHistoryRequest;
use Google\Service\AirQuality\LookupHistoryResponse;


class History extends \Google\Service\Resource
{
  
  public function lookup(LookupHistoryRequest $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('lookup', [$params], LookupHistoryResponse::class);
  }
}


class_alias(History::class, 'Google_Service_AirQuality_Resource_History');
