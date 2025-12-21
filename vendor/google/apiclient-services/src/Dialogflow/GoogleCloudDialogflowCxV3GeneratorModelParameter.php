<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3GeneratorModelParameter extends \Google\Model
{
  
  public $maxDecodeSteps;
  
  public $temperature;
  
  public $topK;
  
  public $topP;

  
  public function setMaxDecodeSteps($maxDecodeSteps)
  {
    $this->maxDecodeSteps = $maxDecodeSteps;
  }
  
  public function getMaxDecodeSteps()
  {
    return $this->maxDecodeSteps;
  }
  
  public function setTemperature($temperature)
  {
    $this->temperature = $temperature;
  }
  
  public function getTemperature()
  {
    return $this->temperature;
  }
  
  public function setTopK($topK)
  {
    $this->topK = $topK;
  }
  
  public function getTopK()
  {
    return $this->topK;
  }
  
  public function setTopP($topP)
  {
    $this->topP = $topP;
  }
  
  public function getTopP()
  {
    return $this->topP;
  }
}


class_alias(GoogleCloudDialogflowCxV3GeneratorModelParameter::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3GeneratorModelParameter');
