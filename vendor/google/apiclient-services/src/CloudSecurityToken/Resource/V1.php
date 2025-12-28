<?php


namespace Google\Service\CloudSecurityToken\Resource;

use Google\Service\CloudSecurityToken\GoogleIdentityStsV1ExchangeTokenRequest;
use Google\Service\CloudSecurityToken\GoogleIdentityStsV1ExchangeTokenResponse;


class V1 extends \Google\Service\Resource
{
  
  public function token(GoogleIdentityStsV1ExchangeTokenRequest $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('token', [$params], GoogleIdentityStsV1ExchangeTokenResponse::class);
  }
}


class_alias(V1::class, 'Google_Service_CloudSecurityToken_Resource_V1');
