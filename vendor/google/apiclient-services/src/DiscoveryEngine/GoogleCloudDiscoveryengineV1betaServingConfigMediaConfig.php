<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1betaServingConfigMediaConfig extends \Google\Model
{
  
  public $contentFreshnessCutoffDays;
  
  public $contentWatchedPercentageThreshold;
  
  public $contentWatchedSecondsThreshold;
  
  public $demotionEventType;

  
  public function setContentFreshnessCutoffDays($contentFreshnessCutoffDays)
  {
    $this->contentFreshnessCutoffDays = $contentFreshnessCutoffDays;
  }
  
  public function getContentFreshnessCutoffDays()
  {
    return $this->contentFreshnessCutoffDays;
  }
  
  public function setContentWatchedPercentageThreshold($contentWatchedPercentageThreshold)
  {
    $this->contentWatchedPercentageThreshold = $contentWatchedPercentageThreshold;
  }
  
  public function getContentWatchedPercentageThreshold()
  {
    return $this->contentWatchedPercentageThreshold;
  }
  
  public function setContentWatchedSecondsThreshold($contentWatchedSecondsThreshold)
  {
    $this->contentWatchedSecondsThreshold = $contentWatchedSecondsThreshold;
  }
  
  public function getContentWatchedSecondsThreshold()
  {
    return $this->contentWatchedSecondsThreshold;
  }
  
  public function setDemotionEventType($demotionEventType)
  {
    $this->demotionEventType = $demotionEventType;
  }
  
  public function getDemotionEventType()
  {
    return $this->demotionEventType;
  }
}


class_alias(GoogleCloudDiscoveryengineV1betaServingConfigMediaConfig::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1betaServingConfigMediaConfig');
