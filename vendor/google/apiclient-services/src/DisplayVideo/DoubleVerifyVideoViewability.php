<?php


namespace Google\Service\DisplayVideo;

class DoubleVerifyVideoViewability extends \Google\Model
{
  
  public const PLAYER_IMPRESSION_RATE_PLAYER_SIZE_400X300_UNSPECIFIED = 'PLAYER_SIZE_400X300_UNSPECIFIED';
  
  public const PLAYER_IMPRESSION_RATE_PLAYER_SIZE_400X300_95 = 'PLAYER_SIZE_400X300_95';
  
  public const PLAYER_IMPRESSION_RATE_PLAYER_SIZE_400X300_70 = 'PLAYER_SIZE_400X300_70';
  
  public const PLAYER_IMPRESSION_RATE_PLAYER_SIZE_400X300_25 = 'PLAYER_SIZE_400X300_25';
  
  public const PLAYER_IMPRESSION_RATE_PLAYER_SIZE_400X300_5 = 'PLAYER_SIZE_400X300_5';
  
  public const VIDEO_IAB_VIDEO_IAB_UNSPECIFIED = 'VIDEO_IAB_UNSPECIFIED';
  
  public const VIDEO_IAB_IAB_VIEWABILITY_80_PERCENT_HIGHER = 'IAB_VIEWABILITY_80_PERCENT_HIGHER';
  
  public const VIDEO_IAB_IAB_VIEWABILITY_75_PERCENT_HIGHER = 'IAB_VIEWABILITY_75_PERCENT_HIGHER';
  
  public const VIDEO_IAB_IAB_VIEWABILITY_70_PERCENT_HIGHER = 'IAB_VIEWABILITY_70_PERCENT_HIGHER';
  
  public const VIDEO_IAB_IAB_VIEWABILITY_65_PERCENT_HIHGER = 'IAB_VIEWABILITY_65_PERCENT_HIHGER';
  
  public const VIDEO_IAB_IAB_VIEWABILITY_60_PERCENT_HIGHER = 'IAB_VIEWABILITY_60_PERCENT_HIGHER';
  
  public const VIDEO_IAB_IAB_VIEWABILITY_55_PERCENT_HIHGER = 'IAB_VIEWABILITY_55_PERCENT_HIHGER';
  
  public const VIDEO_IAB_IAB_VIEWABILITY_50_PERCENT_HIGHER = 'IAB_VIEWABILITY_50_PERCENT_HIGHER';
  
  public const VIDEO_IAB_IAB_VIEWABILITY_40_PERCENT_HIHGER = 'IAB_VIEWABILITY_40_PERCENT_HIHGER';
  
  public const VIDEO_IAB_IAB_VIEWABILITY_30_PERCENT_HIHGER = 'IAB_VIEWABILITY_30_PERCENT_HIHGER';
  
  public const VIDEO_VIEWABLE_RATE_VIDEO_VIEWABLE_RATE_UNSPECIFIED = 'VIDEO_VIEWABLE_RATE_UNSPECIFIED';
  
  public const VIDEO_VIEWABLE_RATE_VIEWED_PERFORMANCE_40_PERCENT_HIGHER = 'VIEWED_PERFORMANCE_40_PERCENT_HIGHER';
  
  public const VIDEO_VIEWABLE_RATE_VIEWED_PERFORMANCE_35_PERCENT_HIGHER = 'VIEWED_PERFORMANCE_35_PERCENT_HIGHER';
  
  public const VIDEO_VIEWABLE_RATE_VIEWED_PERFORMANCE_30_PERCENT_HIGHER = 'VIEWED_PERFORMANCE_30_PERCENT_HIGHER';
  
  public const VIDEO_VIEWABLE_RATE_VIEWED_PERFORMANCE_25_PERCENT_HIGHER = 'VIEWED_PERFORMANCE_25_PERCENT_HIGHER';
  
  public const VIDEO_VIEWABLE_RATE_VIEWED_PERFORMANCE_20_PERCENT_HIGHER = 'VIEWED_PERFORMANCE_20_PERCENT_HIGHER';
  
  public const VIDEO_VIEWABLE_RATE_VIEWED_PERFORMANCE_10_PERCENT_HIGHER = 'VIEWED_PERFORMANCE_10_PERCENT_HIGHER';
  
  public $playerImpressionRate;
  
  public $videoIab;
  
  public $videoViewableRate;

  
  public function setPlayerImpressionRate($playerImpressionRate)
  {
    $this->playerImpressionRate = $playerImpressionRate;
  }
  
  public function getPlayerImpressionRate()
  {
    return $this->playerImpressionRate;
  }
  
  public function setVideoIab($videoIab)
  {
    $this->videoIab = $videoIab;
  }
  
  public function getVideoIab()
  {
    return $this->videoIab;
  }
  
  public function setVideoViewableRate($videoViewableRate)
  {
    $this->videoViewableRate = $videoViewableRate;
  }
  
  public function getVideoViewableRate()
  {
    return $this->videoViewableRate;
  }
}


class_alias(DoubleVerifyVideoViewability::class, 'Google_Service_DisplayVideo_DoubleVerifyVideoViewability');
