<?php


namespace Google\Service\WebRisk\Resource;

use Google\Service\WebRisk\GoogleCloudWebriskV1ComputeThreatListDiffResponse;


class ThreatLists extends \Google\Service\Resource
{
  
  public function computeDiff($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('computeDiff', [$params], GoogleCloudWebriskV1ComputeThreatListDiffResponse::class);
  }
}


class_alias(ThreatLists::class, 'Google_Service_WebRisk_Resource_ThreatLists');
