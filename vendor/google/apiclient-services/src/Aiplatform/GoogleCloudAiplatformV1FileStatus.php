<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1FileStatus extends \Google\Model
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_ACTIVE = 'ACTIVE';
  
  public const STATE_ERROR = 'ERROR';
  
  public $errorStatus;
  
  public $state;

  
  public function setErrorStatus($errorStatus)
  {
    $this->errorStatus = $errorStatus;
  }
  
  public function getErrorStatus()
  {
    return $this->errorStatus;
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


class_alias(GoogleCloudAiplatformV1FileStatus::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1FileStatus');
