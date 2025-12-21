<?php


namespace Google\Service\Safebrowsing\Resource;

use Google\Service\Safebrowsing\GoogleSecuritySafebrowsingV4FindFullHashesResponse;


class EncodedFullHashes extends \Google\Service\Resource
{
  
  public function get($encodedRequest, $optParams = [])
  {
    $params = ['encodedRequest' => $encodedRequest];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], GoogleSecuritySafebrowsingV4FindFullHashesResponse::class);
  }
}


class_alias(EncodedFullHashes::class, 'Google_Service_Safebrowsing_Resource_EncodedFullHashes');
