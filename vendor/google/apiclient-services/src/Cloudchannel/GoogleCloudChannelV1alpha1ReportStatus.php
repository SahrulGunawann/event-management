<?php


namespace Google\Service\Cloudchannel;

class GoogleCloudChannelV1alpha1ReportStatus extends \Google\Model
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_STARTED = 'STARTED';
  
  public const STATE_WRITING = 'WRITING';
  
  public const STATE_AVAILABLE = 'AVAILABLE';
  
  public const STATE_FAILED = 'FAILED';
  
  public $endTime;
  
  public $startTime;
  
  public $state;

  
  public function setEndTime($endTime)
  {
    $this->endTime = $endTime;
  }
  
  public function getEndTime()
  {
    return $this->endTime;
  }
  
  public function setStartTime($startTime)
  {
    $this->startTime = $startTime;
  }
  
  public function getStartTime()
  {
    return $this->startTime;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
}


class_alias(GoogleCloudChannelV1alpha1ReportStatus::class, 'Google_Service_Cloudchannel_GoogleCloudChannelV1alpha1ReportStatus');
