<?php


namespace Google\Service\HangoutsChat;

class DynamiteIntegrationLogEntry extends \Google\Model
{
  
  public $deployment;
  
  public $deploymentFunction;
  protected $errorType = Status::class;
  protected $errorDataType = '';

  
  public function setDeployment($deployment)
  {
    $this->deployment = $deployment;
  }
  
  public function getDeployment()
  {
    return $this->deployment;
  }
  
  public function setDeploymentFunction($deploymentFunction)
  {
    $this->deploymentFunction = $deploymentFunction;
  }
  
  public function getDeploymentFunction()
  {
    return $this->deploymentFunction;
  }
  
  public function setError(Status $error)
  {
    $this->error = $error;
  }
  
  public function getError()
  {
    return $this->error;
  }
}


class_alias(DynamiteIntegrationLogEntry::class, 'Google_Service_HangoutsChat_DynamiteIntegrationLogEntry');
