<?php


namespace Google\Service\CloudHealthcare;

class ProgressCounter extends \Google\Model
{
  
  public $failure;
  
  public $pending;
  
  public $secondaryFailure;
  
  public $secondarySuccess;
  
  public $success;

  
  public function setFailure($failure)
  {
    $this->failure = $failure;
  }
  
  public function getFailure()
  {
    return $this->failure;
  }
  
  public function setPending($pending)
  {
    $this->pending = $pending;
  }
  
  public function getPending()
  {
    return $this->pending;
  }
  
  public function setSecondaryFailure($secondaryFailure)
  {
    $this->secondaryFailure = $secondaryFailure;
  }
  
  public function getSecondaryFailure()
  {
    return $this->secondaryFailure;
  }
  
  public function setSecondarySuccess($secondarySuccess)
  {
    $this->secondarySuccess = $secondarySuccess;
  }
  
  public function getSecondarySuccess()
  {
    return $this->secondarySuccess;
  }
  
  public function setSuccess($success)
  {
    $this->success = $success;
  }
  
  public function getSuccess()
  {
    return $this->success;
  }
}


class_alias(ProgressCounter::class, 'Google_Service_CloudHealthcare_ProgressCounter');
