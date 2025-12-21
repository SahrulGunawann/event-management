<?php


namespace Google\Service\MyBusinessVerifications\Resource;

use Google\Service\MyBusinessVerifications\GenerateInstantVerificationTokenRequest;
use Google\Service\MyBusinessVerifications\GenerateInstantVerificationTokenResponse;


class VerificationTokens extends \Google\Service\Resource
{
  
  public function generate(GenerateInstantVerificationTokenRequest $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('generate', [$params], GenerateInstantVerificationTokenResponse::class);
  }
}


class_alias(VerificationTokens::class, 'Google_Service_MyBusinessVerifications_Resource_VerificationTokens');
