<?php


namespace Google\Service\DisplayVideo;

class TargetingExpansionConfig extends \Google\Model
{
  
  public const AUDIENCE_EXPANSION_LEVEL_UNKNOWN = 'UNKNOWN';
  
  public const AUDIENCE_EXPANSION_LEVEL_NO_REACH = 'NO_REACH';
  
  public const AUDIENCE_EXPANSION_LEVEL_LEAST_REACH = 'LEAST_REACH';
  
  public const AUDIENCE_EXPANSION_LEVEL_MID_REACH = 'MID_REACH';
  
  public const AUDIENCE_EXPANSION_LEVEL_MOST_REACH = 'MOST_REACH';
  
  public $audienceExpansionLevel;
  
  public $audienceExpansionSeedListExcluded;
  
  public $enableOptimizedTargeting;

  
  public function setAudienceExpansionLevel($audienceExpansionLevel)
  {
    $this->audienceExpansionLevel = $audienceExpansionLevel;
  }
  
  public function getAudienceExpansionLevel()
  {
    return $this->audienceExpansionLevel;
  }
  
  public function setAudienceExpansionSeedListExcluded($audienceExpansionSeedListExcluded)
  {
    $this->audienceExpansionSeedListExcluded = $audienceExpansionSeedListExcluded;
  }
  
  public function getAudienceExpansionSeedListExcluded()
  {
    return $this->audienceExpansionSeedListExcluded;
  }
  
  public function setEnableOptimizedTargeting($enableOptimizedTargeting)
  {
    $this->enableOptimizedTargeting = $enableOptimizedTargeting;
  }
  
  public function getEnableOptimizedTargeting()
  {
    return $this->enableOptimizedTargeting;
  }
}


class_alias(TargetingExpansionConfig::class, 'Google_Service_DisplayVideo_TargetingExpansionConfig');
