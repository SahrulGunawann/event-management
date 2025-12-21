<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1AdvancedCompleteQueryResponseQuerySuggestion extends \Google\Collection
{
  protected $collection_key = 'dataStore';
  
  public $completableFieldPaths;
  
  public $dataStore;
  
  public $score;
  
  public $suggestion;

  
  public function setCompletableFieldPaths($completableFieldPaths)
  {
    $this->completableFieldPaths = $completableFieldPaths;
  }
  
  public function getCompletableFieldPaths()
  {
    return $this->completableFieldPaths;
  }
  
  public function setDataStore($dataStore)
  {
    $this->dataStore = $dataStore;
  }
  
  public function getDataStore()
  {
    return $this->dataStore;
  }
  public function setScore($score)
  {
    $this->score = $score;
  }
  public function getScore()
  {
    return $this->score;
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


class_alias(GoogleCloudDiscoveryengineV1AdvancedCompleteQueryResponseQuerySuggestion::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1AdvancedCompleteQueryResponseQuerySuggestion');
