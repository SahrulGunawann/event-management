<?php


namespace Google\Service\CloudComposer;

class StopAirflowCommandRequest extends \Google\Model
{
  
  public $executionId;
  
  public $force;
  
  public $pod;
  
  public $podNamespace;

  
  public function setExecutionId($executionId)
  {
    $this->executionId = $executionId;
  }
  
  public function getExecutionId()
  {
    return $this->executionId;
  }
  
  public function setForce($force)
  {
    $this->force = $force;
  }
  
  public function getForce()
  {
    return $this->force;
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


class_alias(StopAirflowCommandRequest::class, 'Google_Service_CloudComposer_StopAirflowCommandRequest');
