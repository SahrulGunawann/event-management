<?php


namespace Google\Service\DisplayVideo;

class DoubleVerifyDisplayViewability extends \Google\Model
{
  
  public const IAB_IAB_VIEWED_RATE_UNSPECIFIED = 'IAB_VIEWED_RATE_UNSPECIFIED';
  
  public const IAB_IAB_VIEWED_RATE_80_PERCENT_HIGHER = 'IAB_VIEWED_RATE_80_PERCENT_HIGHER';
  
  public const IAB_IAB_VIEWED_RATE_75_PERCENT_HIGHER = 'IAB_VIEWED_RATE_75_PERCENT_HIGHER';
  
  public const IAB_IAB_VIEWED_RATE_70_PERCENT_HIGHER = 'IAB_VIEWED_RATE_70_PERCENT_HIGHER';
  
  public const IAB_IAB_VIEWED_RATE_65_PERCENT_HIGHER = 'IAB_VIEWED_RATE_65_PERCENT_HIGHER';
  
  public const IAB_IAB_VIEWED_RATE_60_PERCENT_HIGHER = 'IAB_VIEWED_RATE_60_PERCENT_HIGHER';
  
  public const IAB_IAB_VIEWED_RATE_55_PERCENT_HIGHER = 'IAB_VIEWED_RATE_55_PERCENT_HIGHER';
  
  public const IAB_IAB_VIEWED_RATE_50_PERCENT_HIGHER = 'IAB_VIEWED_RATE_50_PERCENT_HIGHER';
  
  public const IAB_IAB_VIEWED_RATE_40_PERCENT_HIGHER = 'IAB_VIEWED_RATE_40_PERCENT_HIGHER';
  
  public const IAB_IAB_VIEWED_RATE_30_PERCENT_HIGHER = 'IAB_VIEWED_RATE_30_PERCENT_HIGHER';
  
  public const VIEWABLE_DURING_AVERAGE_VIEW_DURATION_UNSPECIFIED = 'AVERAGE_VIEW_DURATION_UNSPECIFIED';
  
  public const VIEWABLE_DURING_AVERAGE_VIEW_DURATION_5_SEC = 'AVERAGE_VIEW_DURATION_5_SEC';
  
  public const VIEWABLE_DURING_AVERAGE_VIEW_DURATION_10_SEC = 'AVERAGE_VIEW_DURATION_10_SEC';
  
  public const VIEWABLE_DURING_AVERAGE_VIEW_DURATION_15_SEC = 'AVERAGE_VIEW_DURATION_15_SEC';
  
  public $iab;
  
  public $viewableDuring;

  
  public function setIab($iab)
  {
    $this->iab = $iab;
  }
  
  public function getIab()
  {
    return $this->iab;
  }
  
  public function setViewableDuring($viewableDuring)
  {
    $this->viewableDuring = $viewableDuring;
  }
  
  public function getViewableDuring()
  {
    return $this->viewableDuring;
  }
}


class_alias(DoubleVerifyDisplayViewability::class, 'Google_Service_DisplayVideo_DoubleVerifyDisplayViewability');
