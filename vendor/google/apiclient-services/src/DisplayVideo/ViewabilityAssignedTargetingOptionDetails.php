<?php


namespace Google\Service\DisplayVideo;

class ViewabilityAssignedTargetingOptionDetails extends \Google\Model
{
  
  public const VIEWABILITY_VIEWABILITY_UNSPECIFIED = 'VIEWABILITY_UNSPECIFIED';
  
  public const VIEWABILITY_VIEWABILITY_10_PERCENT_OR_MORE = 'VIEWABILITY_10_PERCENT_OR_MORE';
  
  public const VIEWABILITY_VIEWABILITY_20_PERCENT_OR_MORE = 'VIEWABILITY_20_PERCENT_OR_MORE';
  
  public const VIEWABILITY_VIEWABILITY_30_PERCENT_OR_MORE = 'VIEWABILITY_30_PERCENT_OR_MORE';
  
  public const VIEWABILITY_VIEWABILITY_40_PERCENT_OR_MORE = 'VIEWABILITY_40_PERCENT_OR_MORE';
  
  public const VIEWABILITY_VIEWABILITY_50_PERCENT_OR_MORE = 'VIEWABILITY_50_PERCENT_OR_MORE';
  
  public const VIEWABILITY_VIEWABILITY_60_PERCENT_OR_MORE = 'VIEWABILITY_60_PERCENT_OR_MORE';
  
  public const VIEWABILITY_VIEWABILITY_70_PERCENT_OR_MORE = 'VIEWABILITY_70_PERCENT_OR_MORE';
  
  public const VIEWABILITY_VIEWABILITY_80_PERCENT_OR_MORE = 'VIEWABILITY_80_PERCENT_OR_MORE';
  
  public const VIEWABILITY_VIEWABILITY_90_PERCENT_OR_MORE = 'VIEWABILITY_90_PERCENT_OR_MORE';
  
  public $viewability;

  
  public function setViewability($viewability)
  {
    $this->viewability = $viewability;
  }
  
  public function getViewability()
  {
    return $this->viewability;
  }
}


class_alias(ViewabilityAssignedTargetingOptionDetails::class, 'Google_Service_DisplayVideo_ViewabilityAssignedTargetingOptionDetails');
