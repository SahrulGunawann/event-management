<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1CorpusStatus extends \Google\Model
{
  
  public const STATE_UNKNOWN = 'UNKNOWN';
  
  public const STATE_INITIALIZED = 'INITIALIZED';
  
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


class_alias(GoogleCloudAiplatformV1CorpusStatus::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1CorpusStatus');
