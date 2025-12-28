<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1GenerateGroundedContentRequestGenerationSpec extends \Google\Model
{
  
  public $frequencyPenalty;
  
  public $languageCode;
  
  public $maxOutputTokens;
  
  public $modelId;
  
  public $presencePenalty;
  
  public $seed;
  
  public $temperature;
  
  public $topK;
  
  public $topP;

  
  public function setFrequencyPenalty($frequencyPenalty)
  {
    $this->frequencyPenalty = $frequencyPenalty;
  }
  
  public function getFrequencyPenalty()
  {
    return $this->frequencyPenalty;
  }
  
  public function setLanguageCode($languageCode)
  {
    $this->languageCode = $languageCode;
  }
  
  public function getLanguageCode()
  {
    return $this->languageCode;
  }
  
  public function setMaxOutputTokens($maxOutputTokens)
  {
    $this->maxOutputTokens = $maxOutputTokens;
  }
  
  public function getMaxOutputTokens()
  {
    return $this->maxOutputTokens;
  }
  
  public function setModelId($modelId)
  {
    $this->modelId = $modelId;
  }
  
  public function getModelId()
  {
    return $this->modelId;
  }
  
  public function setPresencePenalty($presencePenalty)
  {
    $this->presencePenalty = $presencePenalty;
  }
  
  public function getPresencePenalty()
  {
    return $this->presencePenalty;
  }
  
  public function setSeed($seed)
  {
    $this->seed = $seed;
  }
  
  public function getSeed()
  {
    return $this->seed;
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


class_alias(GoogleCloudDiscoveryengineV1GenerateGroundedContentRequestGenerationSpec::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1GenerateGroundedContentRequestGenerationSpec');
