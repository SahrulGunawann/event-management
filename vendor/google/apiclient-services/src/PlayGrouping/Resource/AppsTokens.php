<?php


namespace Google\Service\PlayGrouping\Resource;

use Google\Service\PlayGrouping\VerifyTokenRequest;
use Google\Service\PlayGrouping\VerifyTokenResponse;


class AppsTokens extends \Google\Service\Resource
{
  
  public function verify($appPackage, $token, VerifyTokenRequest $postBody, $optParams = [])
  {
    $params = ['appPackage' => $appPackage, 'token' => $token, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('verify', [$params], VerifyTokenResponse::class);
  }
}


class_alias(AppsTokens::class, 'Google_Service_PlayGrouping_Resource_AppsTokens');
