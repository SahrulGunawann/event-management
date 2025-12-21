<?php


namespace Google\Service\ToolResults;

class MultiStep extends \Google\Model
{
  
  public $multistepNumber;
  protected $primaryStepType = PrimaryStep::class;
  protected $primaryStepDataType = '';
  
  public $primaryStepId;

  
  public function setMultistepNumber($multistepNumber)
  {
    $this->multistepNumber = $multistepNumber;
  }
  
  public function getMultistepNumber()
  {
    return $this->multistepNumber;
  }
  
  public function setPrimaryStep(PrimaryStep $primaryStep)
  {
    $this->primaryStep = $primaryStep;
  }
  
  public function getPrimaryStep()
  {
    return $this->primaryStep;
  }
  
  public function setPrimaryStepId($primaryStepId)
  {
    $this->primaryStepId = $primaryStepId;
  }
  
  public function getPrimaryStepId()
  {
    return $this->primaryStepId;
  }
}


class_alias(MultiStep::class, 'Google_Service_ToolResults_MultiStep');
