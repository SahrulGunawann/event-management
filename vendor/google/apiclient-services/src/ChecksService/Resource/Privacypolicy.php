<?php


namespace Google\Service\ChecksService\Resource;

use Google\Service\ChecksService\AnalyzePrivacyPolicyRequest;
use Google\Service\ChecksService\AnalyzePrivacyPolicyResponse;


class Privacypolicy extends \Google\Service\Resource
{
  
  public function analyze(AnalyzePrivacyPolicyRequest $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('analyze', [$params], AnalyzePrivacyPolicyResponse::class);
  }
}


class_alias(Privacypolicy::class, 'Google_Service_ChecksService_Resource_Privacypolicy');
