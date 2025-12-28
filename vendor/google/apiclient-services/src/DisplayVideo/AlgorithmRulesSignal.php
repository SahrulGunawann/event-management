<?php


namespace Google\Service\DisplayVideo;

class AlgorithmRulesSignal extends \Google\Model
{
  
  public const ACTIVE_VIEW_SIGNAL_ACTIVE_VIEW_SIGNAL_UNSPECIFIED = 'ACTIVE_VIEW_SIGNAL_UNSPECIFIED';
  
  public const ACTIVE_VIEW_SIGNAL_ACTIVE_VIEW_VIEWED = 'ACTIVE_VIEW_VIEWED';
  
  public const ACTIVE_VIEW_SIGNAL_AUDIBLE = 'AUDIBLE';
  
  public const ACTIVE_VIEW_SIGNAL_VIDEO_COMPLETED = 'VIDEO_COMPLETED';
  
  public const ACTIVE_VIEW_SIGNAL_TIME_ON_SCREEN = 'TIME_ON_SCREEN';
  
  public const ACTIVE_VIEW_SIGNAL_VIDEO_PLAYER_SIZE = 'VIDEO_PLAYER_SIZE';
  
  public const ACTIVE_VIEW_SIGNAL_COMPLETED_IN_VIEW_AUDIBLE = 'COMPLETED_IN_VIEW_AUDIBLE';
  
  public const CLICK_SIGNAL_CLICK_SIGNAL_UNSPECIFIED = 'CLICK_SIGNAL_UNSPECIFIED';
  
  public const CLICK_SIGNAL_CLICK = 'CLICK';
  
  public const IMPRESSION_SIGNAL_IMPRESSION_SIGNAL_UNSPECIFIED = 'IMPRESSION_SIGNAL_UNSPECIFIED';
  
  public const IMPRESSION_SIGNAL_DAY_AND_TIME = 'DAY_AND_TIME';
  
  public const IMPRESSION_SIGNAL_DEVICE_TYPE = 'DEVICE_TYPE';
  
  public const IMPRESSION_SIGNAL_AD_POSITION = 'AD_POSITION';
  
  public const IMPRESSION_SIGNAL_OPERATING_SYSTEM_ID = 'OPERATING_SYSTEM_ID';
  
  public const IMPRESSION_SIGNAL_MOBILE_MODEL_ID = 'MOBILE_MODEL_ID';
  
  public const IMPRESSION_SIGNAL_EXCHANGE = 'EXCHANGE';
  
  public const IMPRESSION_SIGNAL_ENVIRONMENT = 'ENVIRONMENT';
  
  public const IMPRESSION_SIGNAL_COUNTRY_ID = 'COUNTRY_ID';
  
  public const IMPRESSION_SIGNAL_CITY_ID = 'CITY_ID';
  
  public const IMPRESSION_SIGNAL_BROWSER_ID = 'BROWSER_ID';
  
  public const IMPRESSION_SIGNAL_CREATIVE_DIMENSION = 'CREATIVE_DIMENSION';
  
  public const IMPRESSION_SIGNAL_VIDEO_CONTENT_DURATION_BUCKET = 'VIDEO_CONTENT_DURATION_BUCKET';
  
  public const IMPRESSION_SIGNAL_VIDEO_DELIVERY_TYPE = 'VIDEO_DELIVERY_TYPE';
  
  public const IMPRESSION_SIGNAL_VIDEO_GENRE_ID = 'VIDEO_GENRE_ID';
  
  public $activeViewSignal;
  
  public $clickSignal;
  
  public $impressionSignal;

  
  public function setActiveViewSignal($activeViewSignal)
  {
    $this->activeViewSignal = $activeViewSignal;
  }
  
  public function getActiveViewSignal()
  {
    return $this->activeViewSignal;
  }
  
  public function setClickSignal($clickSignal)
  {
    $this->clickSignal = $clickSignal;
  }
  
  public function getClickSignal()
  {
    return $this->clickSignal;
  }
  
  public function setImpressionSignal($impressionSignal)
  {
    $this->impressionSignal = $impressionSignal;
  }
  
  public function getImpressionSignal()
  {
    return $this->impressionSignal;
  }
}


class_alias(AlgorithmRulesSignal::class, 'Google_Service_DisplayVideo_AlgorithmRulesSignal');
