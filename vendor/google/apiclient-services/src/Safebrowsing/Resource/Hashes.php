<?php


namespace Google\Service\Safebrowsing\Resource;

use Google\Service\Safebrowsing\GoogleSecuritySafebrowsingV5SearchHashesResponse;


class Hashes extends \Google\Service\Resource
{
  
  public function search($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('search', [$params], GoogleSecuritySafebrowsingV5SearchHashesResponse::class);
  }
}


class_alias(Hashes::class, 'Google_Service_Safebrowsing_Resource_Hashes');
