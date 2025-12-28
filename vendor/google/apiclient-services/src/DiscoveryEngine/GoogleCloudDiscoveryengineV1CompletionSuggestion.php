<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1CompletionSuggestion extends \Google\Collection
{
  protected $collection_key = 'alternativePhrases';
  
  public $alternativePhrases;
  
  public $frequency;
  
  public $globalScore;
  
  public $groupId;
  
  public $groupScore;
  
  public $languageCode;
  
  public $suggestion;

  
  public function setAlternativePhrases($alternativePhrases)
  {
    $this->alternativePhrases = $alternativePhrases;
  }
  
  public function getAlternativePhrases()
  {
    return $this->alternativePhrases;
  }
  
  public function setFrequency($frequency)
  {
    $this->frequency = $frequency;
  }
  
  public function getFrequency()
  {
    return $this->frequency;
  }
  public function setGlobalScore($globalScore)
  {
    $this->globalScore = $globalScore;
  }
  public function getGlobalScore()
  {
    return $this->globalScore;
  }
  
  public function setGroupId($groupId)
  {
    $this->groupId = $groupId;
  }
  
  public function getGroupId()
  {
    return $this->groupId;
  }
  public function setGroupScore($groupScore)
  {
    $this->groupScore = $groupScore;
  }
  public function getGroupScore()
  {
    return $this->groupScore;
  }
  
  public function setLanguageCode($languageCode)
  {
    $this->languageCode = $languageCode;
  }
  
  public function getLanguageCode()
  {
    return $this->languageCode;
  }
  
  public function setSuggestion($suggestion)
  {
    $this->suggestion = $suggestion;
  }
  
  public function getSuggestion()
  {
    return $this->suggestion;
  }
}


class_alias(GoogleCloudDiscoveryengineV1CompletionSuggestion::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1CompletionSuggestion');
