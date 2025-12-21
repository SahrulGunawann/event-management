<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3RolloutState extends \Google\Model
{
  
  public $startTime;
  
  public $step;
  
  public $stepIndex;

  
  public function setStartTime($startTime)
  {
    $this->startTime = $startTime;
  }
  
  public function getStartTime()
  {
    return $this->startTime;
  }
  
  public function setStep($step)
  {
    $this->step = $step;
  }
  
  public function getStep()
  {
    return $this->step;
  }
  
  public function setStepIndex($stepIndex)
  {
    $this->stepIndex = $stepIndex;
  }
  
  public function getStepIndex()
  {
    return $this->stepIndex;
  }
}


class_alias(GoogleCloudDialogflowCxV3RolloutState::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3RolloutState');
