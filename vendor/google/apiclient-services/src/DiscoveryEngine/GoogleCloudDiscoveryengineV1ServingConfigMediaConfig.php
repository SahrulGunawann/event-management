<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1ServingConfigMediaConfig extends \Google\Model
{
  
  public $contentFreshnessCutoffDays;
  
  public $contentWatchedPercentageThreshold;
  
  public $contentWatchedSecondsThreshold;
  
  public $demoteContentWatchedPastDays;
  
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
  
  public function setDemoteContentWatchedPastDays($demoteContentWatchedPastDays)
  {
    $this->demoteContentWatchedPastDays = $demoteContentWatchedPastDays;
  }
  
  public function getDemoteContentWatchedPastDays()
  {
    return $this->demoteContentWatchedPastDays;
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


class_alias(GoogleCloudDiscoveryengineV1ServingConfigMediaConfig::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1ServingConfigMediaConfig');
