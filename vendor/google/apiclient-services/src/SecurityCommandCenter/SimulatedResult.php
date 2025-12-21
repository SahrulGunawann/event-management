<?php


namespace Google\Service\SecurityCommandCenter;

class SimulatedResult extends \Google\Model
{
  protected $errorType = Status::class;
  protected $errorDataType = '';
  protected $findingType = Finding::class;
  protected $findingDataType = '';
  protected $noViolationType = SecuritycenterEmpty::class;
  protected $noViolationDataType = '';

  
  public function setError(Status $error)
  {
    $this->error = $error;
  }
  
  public function getError()
  {
    return $this->error;
  }
  
  public function setFinding(Finding $finding)
  {
    $this->finding = $finding;
  }
  
  public function getFinding()
  {
    return $this->finding;
  }
  
  public function setNoViolation(SecuritycenterEmpty $noViolation)
  {
    $this->noViolation = $noViolation;
  }
  
  public function getNoViolation()
  {
    return $this->noViolation;
  }
}


class_alias(SimulatedResult::class, 'Google_Service_SecurityCommandCenter_SimulatedResult');
