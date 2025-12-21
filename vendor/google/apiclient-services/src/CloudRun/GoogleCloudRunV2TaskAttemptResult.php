<?php


namespace Google\Service\CloudRun;

class GoogleCloudRunV2TaskAttemptResult extends \Google\Model
{
  
  public $exitCode;
  protected $statusType = GoogleRpcStatus::class;
  protected $statusDataType = '';
  
  public $termSignal;

  
  public function setExitCode($exitCode)
  {
    $this->exitCode = $exitCode;
  }
  
  public function getExitCode()
  {
    return $this->exitCode;
  }
  
  public function setStatus(GoogleRpcStatus $status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
  
  public function setTermSignal($termSignal)
  {
    $this->termSignal = $termSignal;
  }
  
  public function getTermSignal()
  {
    return $this->termSignal;
  }
}


class_alias(GoogleCloudRunV2TaskAttemptResult::class, 'Google_Service_CloudRun_GoogleCloudRunV2TaskAttemptResult');
