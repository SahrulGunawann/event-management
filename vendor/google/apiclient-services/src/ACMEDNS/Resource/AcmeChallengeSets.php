<?php


namespace Google\Service\ACMEDNS\Resource;

use Google\Service\ACMEDNS\AcmeChallengeSet;
use Google\Service\ACMEDNS\RotateChallengesRequest;


class AcmeChallengeSets extends \Google\Service\Resource
{
  
  public function get($rootDomain, $optParams = [])
  {
    $params = ['rootDomain' => $rootDomain];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], AcmeChallengeSet::class);
  }
  
  public function rotateChallenges($rootDomain, RotateChallengesRequest $postBody, $optParams = [])
  {
    $params = ['rootDomain' => $rootDomain, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('rotateChallenges', [$params], AcmeChallengeSet::class);
  }
}


class_alias(AcmeChallengeSets::class, 'Google_Service_ACMEDNS_Resource_AcmeChallengeSets');
