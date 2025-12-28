<?php


namespace Google\Service\PlayIntegrity\Resource;

use Google\Service\PlayIntegrity\DecodeIntegrityTokenRequest;
use Google\Service\PlayIntegrity\DecodeIntegrityTokenResponse;
use Google\Service\PlayIntegrity\DecodePcIntegrityTokenRequest;
use Google\Service\PlayIntegrity\DecodePcIntegrityTokenResponse;


class V1 extends \Google\Service\Resource
{
  
  public function decodeIntegrityToken($packageName, DecodeIntegrityTokenRequest $postBody, $optParams = [])
  {
    $params = ['packageName' => $packageName, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('decodeIntegrityToken', [$params], DecodeIntegrityTokenResponse::class);
  }
  
  public function decodePcIntegrityToken($packageName, DecodePcIntegrityTokenRequest $postBody, $optParams = [])
  {
    $params = ['packageName' => $packageName, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('decodePcIntegrityToken', [$params], DecodePcIntegrityTokenResponse::class);
  }
}


class_alias(V1::class, 'Google_Service_PlayIntegrity_Resource_V1');
