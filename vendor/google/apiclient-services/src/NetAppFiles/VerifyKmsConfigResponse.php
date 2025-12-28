<?php


namespace Google\Service\NetAppFiles;

class VerifyKmsConfigResponse extends \Google\Model
{
  
  public $healthError;
  
  public $healthy;
  
  public $instructions;

  
  public function setHealthError($healthError)
  {
    $this->healthError = $healthError;
  }
  
  public function getHealthError()
  {
    return $this->healthError;
  }
  
  public function setHealthy($healthy)
  {
    $this->healthy = $healthy;
  }
  
  public function getHealthy()
  {
    return $this->healthy;
  }
  
  public function setInstructions($instructions)
  {
    $this->instructions = $instructions;
  }
  
  public function getInstructions()
  {
    return $this->instructions;
  }
}


class_alias(VerifyKmsConfigResponse::class, 'Google_Service_NetAppFiles_VerifyKmsConfigResponse');
