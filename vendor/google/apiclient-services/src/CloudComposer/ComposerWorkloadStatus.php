<?php


namespace Google\Service\CloudComposer;

class ComposerWorkloadStatus extends \Google\Model
{
  
  public const STATE_COMPOSER_WORKLOAD_STATE_UNSPECIFIED = 'COMPOSER_WORKLOAD_STATE_UNSPECIFIED';
  
  public const STATE_PENDING = 'PENDING';
  
  public const STATE_OK = 'OK';
  
  public const STATE_WARNING = 'WARNING';
  
  public const STATE_ERROR = 'ERROR';
  
  public const STATE_SUCCEEDED = 'SUCCEEDED';
  
  public const STATE_FAILED = 'FAILED';
  
  public $detailedStatusMessage;
  
  public $state;
  
  public $statusMessage;

  
  public function setDetailedStatusMessage($detailedStatusMessage)
  {
    $this->detailedStatusMessage = $detailedStatusMessage;
  }
  
  public function getDetailedStatusMessage()
  {
    return $this->detailedStatusMessage;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setStatusMessage($statusMessage)
  {
    $this->statusMessage = $statusMessage;
  }
  
  public function getStatusMessage()
  {
    return $this->statusMessage;
  }
}


class_alias(ComposerWorkloadStatus::class, 'Google_Service_CloudComposer_ComposerWorkloadStatus');
