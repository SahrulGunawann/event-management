<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1CheckGroundingSpec extends \Google\Model
{
  
  public $citationThreshold;
  
  public $enableClaimLevelScore;

  public function setCitationThreshold($citationThreshold)
  {
    $this->citationThreshold = $citationThreshold;
  }
  public function getCitationThreshold()
  {
    return $this->citationThreshold;
  }
  
  public function setEnableClaimLevelScore($enableClaimLevelScore)
  {
    $this->enableClaimLevelScore = $enableClaimLevelScore;
  }
  
  public function getEnableClaimLevelScore()
  {
    return $this->enableClaimLevelScore;
  }
}


class_alias(GoogleCloudDiscoveryengineV1CheckGroundingSpec::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1CheckGroundingSpec');
