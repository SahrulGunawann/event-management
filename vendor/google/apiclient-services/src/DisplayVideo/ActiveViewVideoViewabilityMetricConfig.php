<?php


namespace Google\Service\DisplayVideo;

class ActiveViewVideoViewabilityMetricConfig extends \Google\Model
{
  
  public const MINIMUM_DURATION_VIDEO_DURATION_UNSPECIFIED = 'VIDEO_DURATION_UNSPECIFIED';
  
  public const MINIMUM_DURATION_VIDEO_DURATION_SECONDS_NONE = 'VIDEO_DURATION_SECONDS_NONE';
  
  public const MINIMUM_DURATION_VIDEO_DURATION_SECONDS_0 = 'VIDEO_DURATION_SECONDS_0';
  
  public const MINIMUM_DURATION_VIDEO_DURATION_SECONDS_1 = 'VIDEO_DURATION_SECONDS_1';
  
  public const MINIMUM_DURATION_VIDEO_DURATION_SECONDS_2 = 'VIDEO_DURATION_SECONDS_2';
  
  public const MINIMUM_DURATION_VIDEO_DURATION_SECONDS_3 = 'VIDEO_DURATION_SECONDS_3';
  
  public const MINIMUM_DURATION_VIDEO_DURATION_SECONDS_4 = 'VIDEO_DURATION_SECONDS_4';
  
  public const MINIMUM_DURATION_VIDEO_DURATION_SECONDS_5 = 'VIDEO_DURATION_SECONDS_5';
  
  public const MINIMUM_DURATION_VIDEO_DURATION_SECONDS_6 = 'VIDEO_DURATION_SECONDS_6';
  
  public const MINIMUM_DURATION_VIDEO_DURATION_SECONDS_7 = 'VIDEO_DURATION_SECONDS_7';
  
  public const MINIMUM_DURATION_VIDEO_DURATION_SECONDS_8 = 'VIDEO_DURATION_SECONDS_8';
  
  public const MINIMUM_DURATION_VIDEO_DURATION_SECONDS_9 = 'VIDEO_DURATION_SECONDS_9';
  
  public const MINIMUM_DURATION_VIDEO_DURATION_SECONDS_10 = 'VIDEO_DURATION_SECONDS_10';
  
  public const MINIMUM_DURATION_VIDEO_DURATION_SECONDS_11 = 'VIDEO_DURATION_SECONDS_11';
  
  public const MINIMUM_DURATION_VIDEO_DURATION_SECONDS_12 = 'VIDEO_DURATION_SECONDS_12';
  
  public const MINIMUM_DURATION_VIDEO_DURATION_SECONDS_13 = 'VIDEO_DURATION_SECONDS_13';
  
  public const MINIMUM_DURATION_VIDEO_DURATION_SECONDS_14 = 'VIDEO_DURATION_SECONDS_14';
  
  public const MINIMUM_DURATION_VIDEO_DURATION_SECONDS_15 = 'VIDEO_DURATION_SECONDS_15';
  
  public const MINIMUM_DURATION_VIDEO_DURATION_SECONDS_30 = 'VIDEO_DURATION_SECONDS_30';
  
  public const MINIMUM_DURATION_VIDEO_DURATION_SECONDS_45 = 'VIDEO_DURATION_SECONDS_45';
  
  public const MINIMUM_DURATION_VIDEO_DURATION_SECONDS_60 = 'VIDEO_DURATION_SECONDS_60';
  
  public const MINIMUM_QUARTILE_VIDEO_DURATION_QUARTILE_UNSPECIFIED = 'VIDEO_DURATION_QUARTILE_UNSPECIFIED';
  
  public const MINIMUM_QUARTILE_VIDEO_DURATION_QUARTILE_NONE = 'VIDEO_DURATION_QUARTILE_NONE';
  
  public const MINIMUM_QUARTILE_VIDEO_DURATION_QUARTILE_FIRST = 'VIDEO_DURATION_QUARTILE_FIRST';
  
  public const MINIMUM_QUARTILE_VIDEO_DURATION_QUARTILE_SECOND = 'VIDEO_DURATION_QUARTILE_SECOND';
  
  public const MINIMUM_QUARTILE_VIDEO_DURATION_QUARTILE_THIRD = 'VIDEO_DURATION_QUARTILE_THIRD';
  
  public const MINIMUM_QUARTILE_VIDEO_DURATION_QUARTILE_FOURTH = 'VIDEO_DURATION_QUARTILE_FOURTH';
  
  public const MINIMUM_VIEWABILITY_VIEWABILITY_PERCENT_UNSPECIFIED = 'VIEWABILITY_PERCENT_UNSPECIFIED';
  
  public const MINIMUM_VIEWABILITY_VIEWABILITY_PERCENT_0 = 'VIEWABILITY_PERCENT_0';
  
  public const MINIMUM_VIEWABILITY_VIEWABILITY_PERCENT_25 = 'VIEWABILITY_PERCENT_25';
  
  public const MINIMUM_VIEWABILITY_VIEWABILITY_PERCENT_50 = 'VIEWABILITY_PERCENT_50';
  
  public const MINIMUM_VIEWABILITY_VIEWABILITY_PERCENT_75 = 'VIEWABILITY_PERCENT_75';
  
  public const MINIMUM_VIEWABILITY_VIEWABILITY_PERCENT_100 = 'VIEWABILITY_PERCENT_100';
  
  public const MINIMUM_VOLUME_VIDEO_VOLUME_PERCENT_UNSPECIFIED = 'VIDEO_VOLUME_PERCENT_UNSPECIFIED';
  
  public const MINIMUM_VOLUME_VIDEO_VOLUME_PERCENT_0 = 'VIDEO_VOLUME_PERCENT_0';
  
  public const MINIMUM_VOLUME_VIDEO_VOLUME_PERCENT_10 = 'VIDEO_VOLUME_PERCENT_10';
  
  public $displayName;
  
  public $minimumDuration;
  
  public $minimumQuartile;
  
  public $minimumViewability;
  
  public $minimumVolume;

  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setMinimumDuration($minimumDuration)
  {
    $this->minimumDuration = $minimumDuration;
  }
  
  public function getMinimumDuration()
  {
    return $this->minimumDuration;
  }
  
  public function setMinimumQuartile($minimumQuartile)
  {
    $this->minimumQuartile = $minimumQuartile;
  }
  
  public function getMinimumQuartile()
  {
    return $this->minimumQuartile;
  }
  
  public function setMinimumViewability($minimumViewability)
  {
    $this->minimumViewability = $minimumViewability;
  }
  
  public function getMinimumViewability()
  {
    return $this->minimumViewability;
  }
  
  public function setMinimumVolume($minimumVolume)
  {
    $this->minimumVolume = $minimumVolume;
  }
  
  public function getMinimumVolume()
  {
    return $this->minimumVolume;
  }
}


class_alias(ActiveViewVideoViewabilityMetricConfig::class, 'Google_Service_DisplayVideo_ActiveViewVideoViewabilityMetricConfig');
