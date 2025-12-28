<?php


namespace Google\Service\WorkflowExecutions;

class StackTraceElement extends \Google\Model
{
  protected $positionType = Position::class;
  protected $positionDataType = '';
  
  public $routine;
  
  public $step;

  
  public function setPosition(Position $position)
  {
    $this->position = $position;
  }
  
  public function getPosition()
  {
    return $this->position;
  }
  
  public function setRoutine($routine)
  {
    $this->routine = $routine;
  }
  
  public function getRoutine()
  {
    return $this->routine;
  }
  
  public function setStep($step)
  {
    $this->step = $step;
  }
  
  public function getStep()
  {
    return $this->step;
  }
}


class_alias(StackTraceElement::class, 'Google_Service_WorkflowExecutions_StackTraceElement');
