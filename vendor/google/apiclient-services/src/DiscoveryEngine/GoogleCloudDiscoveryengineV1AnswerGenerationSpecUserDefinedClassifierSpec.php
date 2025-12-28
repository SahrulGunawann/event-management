<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1AnswerGenerationSpecUserDefinedClassifierSpec extends \Google\Model
{
  
  public $enableUserDefinedClassifier;
  
  public $modelId;
  
  public $preamble;
  
  public $seed;
  
  public $taskMarker;
  
  public $temperature;
  
  public $topK;
  
  public $topP;

  
  public function setEnableUserDefinedClassifier($enableUserDefinedClassifier)
  {
    $this->enableUserDefinedClassifier = $enableUserDefinedClassifier;
  }
  
  public function getEnableUserDefinedClassifier()
  {
    return $this->enableUserDefinedClassifier;
  }
  
  public function setModelId($modelId)
  {
    $this->modelId = $modelId;
  }
  
  public function getModelId()
  {
    return $this->modelId;
  }
  
  public function setPreamble($preamble)
  {
    $this->preamble = $preamble;
  }
  
  public function getPreamble()
  {
    return $this->preamble;
  }
  
  public function setSeed($seed)
  {
    $this->seed = $seed;
  }
  
  public function getSeed()
  {
    return $this->seed;
  }
  
  public function setTaskMarker($taskMarker)
  {
    $this->taskMarker = $taskMarker;
  }
  
  public function getTaskMarker()
  {
    return $this->taskMarker;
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


class_alias(GoogleCloudDiscoveryengineV1AnswerGenerationSpecUserDefinedClassifierSpec::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1AnswerGenerationSpecUserDefinedClassifierSpec');
