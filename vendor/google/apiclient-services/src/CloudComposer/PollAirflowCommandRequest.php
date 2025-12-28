<?php


namespace Google\Service\CloudComposer;

class PollAirflowCommandRequest extends \Google\Model
{
  
  public $executionId;
  
  public $nextLineNumber;
  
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
  
  public function setNextLineNumber($nextLineNumber)
  {
    $this->nextLineNumber = $nextLineNumber;
  }
  
  public function getNextLineNumber()
  {
    return $this->nextLineNumber;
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


class_alias(PollAirflowCommandRequest::class, 'Google_Service_CloudComposer_PollAirflowCommandRequest');
