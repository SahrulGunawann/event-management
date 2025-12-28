<?php


namespace Google\Service\Safebrowsing\Resource;

use Google\Service\Safebrowsing\GoogleSecuritySafebrowsingV4FindFullHashesRequest;
use Google\Service\Safebrowsing\GoogleSecuritySafebrowsingV4FindFullHashesResponse;


class FullHashes extends \Google\Service\Resource
{
  
  public function find(GoogleSecuritySafebrowsingV4FindFullHashesRequest $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('find', [$params], GoogleSecuritySafebrowsingV4FindFullHashesResponse::class);
  }
}


class_alias(FullHashes::class, 'Google_Service_Safebrowsing_Resource_FullHashes');
