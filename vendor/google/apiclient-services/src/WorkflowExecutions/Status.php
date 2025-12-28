<?php


namespace Google\Service\WorkflowExecutions;

class Status extends \Google\Collection
{
  protected $collection_key = 'currentSteps';
  protected $currentStepsType = Step::class;
  protected $currentStepsDataType = 'array';

  
  public function setCurrentSteps($currentSteps)
  {
    $this->currentSteps = $currentSteps;
  }
  
  public function getCurrentSteps()
  {
    return $this->currentSteps;
  }
}


class_alias(Status::class, 'Google_Service_WorkflowExecutions_Status');
