<?php


namespace Google\Service\Vision;

class GoogleCloudVisionV1p3beta1BatchOperationMetadata extends \Google\Model
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_PROCESSING = 'PROCESSING';
  
  public const STATE_SUCCESSFUL = 'SUCCESSFUL';
  
  public const STATE_FAILED = 'FAILED';
  
  public const STATE_CANCELLED = 'CANCELLED';
  
  public $endTime;
  
  public $state;
  
  public $submitTime;

  
  public function setEndTime($endTime)
  {
    $this->endTime = $endTime;
  }
  
  public function getEndTime()
  {
    return $this->endTime;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setSubmitTime($submitTime)
  {
    $this->submitTime = $submitTime;
  }
  
  public function getSubmitTime()
  {
    return $this->submitTime;
  }
}


class_alias(GoogleCloudVisionV1p3beta1BatchOperationMetadata::class, 'Google_Service_Vision_GoogleCloudVisionV1p3beta1BatchOperationMetadata');
