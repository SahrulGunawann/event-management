<?php


namespace Google\Service\Safebrowsing\Resource;

use Google\Service\Safebrowsing\GoogleSecuritySafebrowsingV4ListThreatListsResponse;


class ThreatLists extends \Google\Service\Resource
{
  
  public function listThreatLists($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], GoogleSecuritySafebrowsingV4ListThreatListsResponse::class);
  }
}


class_alias(ThreatLists::class, 'Google_Service_Safebrowsing_Resource_ThreatLists');
