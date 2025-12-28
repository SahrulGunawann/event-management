<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1OperationMetadataProgress extends \Google\Model
{
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  public const STATE_NOT_STARTED = 'NOT_STARTED';
  public const STATE_IN_PROGRESS = 'IN_PROGRESS';
  public const STATE_FINISHED = 'FINISHED';
  
  public $description;
  
  public $details;
  
  public $percentDone;
  
  public $state;

  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setDetails($details)
  {
    $this->details = $details;
  }
  
  public function getDetails()
  {
    return $this->details;
  }
  
  public function setPercentDone($percentDone)
  {
    $this->percentDone = $percentDone;
  }
  
  public function getPercentDone()
  {
    return $this->percentDone;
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


class_alias(GoogleCloudApigeeV1OperationMetadataProgress::class, 'Google_Service_Apigee_GoogleCloudApigeeV1OperationMetadataProgress');
