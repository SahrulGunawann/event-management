<?php


namespace Google\Service\CloudComposer;

class ExecuteAirflowCommandResponse extends \Google\Model
{
  
  public $error;
  
  public $executionId;
  
  public $pod;
  
  public $podNamespace;

  
  public function setError($error)
  {
    $this->error = $error;
  }
  
  public function getError()
  {
    return $this->error;
  }
  
  public function setExecutionId($executionId)
  {
    $this->executionId = $executionId;
  }
  
  public function getExecutionId()
  {
    return $this->executionId;
  }
  
  public function setPod($pod)
  {
    $this->pod = $pod;
  }
  
  public function getPod()
  {
    return $this->pod;
  }
  
  public function setPodNamespace($podNamespace)
  {
    $this->podNamespace = $podNamespace;
  }
  
  public function getPodNamespace()
  {
    return $this->podNamespace;
  }
}


class_alias(ExecuteAirflowCommandResponse::class, 'Google_Service_CloudComposer_ExecuteAirflowCommandResponse');
