<?php


namespace Google\Service\Verifiedaccess\Resource;

use Google\Service\Verifiedaccess\Challenge as ChallengeModel;
use Google\Service\Verifiedaccess\VerifiedaccessEmpty;
use Google\Service\Verifiedaccess\VerifyChallengeResponseRequest;
use Google\Service\Verifiedaccess\VerifyChallengeResponseResult;


class Challenge extends \Google\Service\Resource
{
  
  public function generate(VerifiedaccessEmpty $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('generate', [$params], ChallengeModel::class);
  }
  
  public function verify(VerifyChallengeResponseRequest $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('verify', [$params], VerifyChallengeResponseResult::class);
  }
}


class_alias(Challenge::class, 'Google_Service_Verifiedaccess_Resource_Challenge');
