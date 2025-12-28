<?php


namespace Google\Service\Safebrowsing\Resource;

use Google\Service\Safebrowsing\GoogleSecuritySafebrowsingV4FetchThreatListUpdatesResponse;


class EncodedUpdates extends \Google\Service\Resource
{
  
  public function get($encodedRequest, $optParams = [])
  {
    $params = ['encodedRequest' => $encodedRequest];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], GoogleSecuritySafebrowsingV4FetchThreatListUpdatesResponse::class);
  }
}


class_alias(EncodedUpdates::class, 'Google_Service_Safebrowsing_Resource_EncodedUpdates');
