<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1betaCheckGroundingSpec extends \Google\Model
{
  public $citationThreshold;

  public function setCitationThreshold($citationThreshold)
  {
    $this->citationThreshold = $citationThreshold;
  }
  public function getCitationThreshold()
  {
    return $this->citationThreshold;
  }
}


class_alias(GoogleCloudDiscoveryengineV1betaCheckGroundingSpec::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1betaCheckGroundingSpec');
