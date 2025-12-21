<?php


namespace Google\Service\WorkflowExecutions;

class Step extends \Google\Model
{
  
  public $routine;
  
  public $step;

  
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


class_alias(Step::class, 'Google_Service_WorkflowExecutions_Step');
