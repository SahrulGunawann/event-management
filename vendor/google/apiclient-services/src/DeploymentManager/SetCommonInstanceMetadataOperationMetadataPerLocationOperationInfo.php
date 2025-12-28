<?php


namespace Google\Service\DeploymentManager;

class SetCommonInstanceMetadataOperationMetadataPerLocationOperationInfo extends \Google\Model
{
  public const STATE_UNSPECIFIED = 'UNSPECIFIED';
  
  public const STATE_PROPAGATING = 'PROPAGATING';
  
  public const STATE_PROPAGATED = 'PROPAGATED';
  
  public const STATE_ABANDONED = 'ABANDONED';
  
  public const STATE_FAILED = 'FAILED';
  
  public const STATE_DONE = 'DONE';
  protected $errorType = Status::class;
  protected $errorDataType = '';
  
  public $state;

  
  public function setError(Status $error)
  {
    $this->error = $error;
  }
  
  public function getError()
  {
    return $this->error;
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


class_alias(SetCommonInstanceMetadataOperationMetadataPerLocationOperationInfo::class, 'Google_Service_DeploymentManager_SetCommonInstanceMetadataOperationMetadataPerLocationOperationInfo');
