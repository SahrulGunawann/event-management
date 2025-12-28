<?php


namespace Google\Service\Safebrowsing\Resource;

use Google\Service\Safebrowsing\GoogleProtobufEmpty;
use Google\Service\Safebrowsing\GoogleSecuritySafebrowsingV4ThreatHit;


class ThreatHits extends \Google\Service\Resource
{
  
  public function create(GoogleSecuritySafebrowsingV4ThreatHit $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], GoogleProtobufEmpty::class);
  }
}


class_alias(ThreatHits::class, 'Google_Service_Safebrowsing_Resource_ThreatHits');
