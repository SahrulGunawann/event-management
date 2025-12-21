<?php


namespace Google\Service\Cloudchannel;

class GoogleCloudChannelV1alpha1Period extends \Google\Model
{
  
  public const PERIOD_TYPE_PERIOD_TYPE_UNSPECIFIED = 'PERIOD_TYPE_UNSPECIFIED';
  
  public const PERIOD_TYPE_DAY = 'DAY';
  
  public const PERIOD_TYPE_MONTH = 'MONTH';
  
  public const PERIOD_TYPE_YEAR = 'YEAR';
  
  public $duration;
  
  public $periodType;

  
  public function setDuration($duration)
  {
    $this->duration = $duration;
  }
  
  public function getDuration()
  {
    return $this->duration;
  }
  
  public function setPeriodType($periodType)
  {
    $this->periodType = $periodType;
  }
  
  public function getPeriodType()
  {
    return $this->periodType;
  }
}


class_alias(GoogleCloudChannelV1alpha1Period::class, 'Google_Service_Cloudchannel_GoogleCloudChannelV1alpha1Period');
