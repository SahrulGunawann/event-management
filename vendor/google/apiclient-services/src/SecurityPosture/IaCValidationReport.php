<?php


namespace Google\Service\SecurityPosture;

class IaCValidationReport extends \Google\Collection
{
  protected $collection_key = 'violations';
  
  public $note;
  protected $violationsType = Violation::class;
  protected $violationsDataType = 'array';

  
  public function setNote($note)
  {
    $this->note = $note;
  }
  
  public function getNote()
  {
    return $this->note;
  }
  
  public function setViolations($violations)
  {
    $this->violations = $violations;
  }
  
  public function getViolations()
  {
    return $this->violations;
  }
}


class_alias(IaCValidationReport::class, 'Google_Service_SecurityPosture_IaCValidationReport');
