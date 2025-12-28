<?php


namespace Google\Service\CloudDeploy;

class TargetsTypeCondition extends \Google\Model
{
  
  public $errorDetails;
  
  public $status;

  
  public function setErrorDetails($errorDetails)
  {
    $this->errorDetails = $errorDetails;
  }
  
  public function getErrorDetails()
  {
    return $this->errorDetails;
  }
  
  public function setStatus($status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
}


class_alias(TargetsTypeCondition::class, 'Google_Service_CloudDeploy_TargetsTypeCondition');
