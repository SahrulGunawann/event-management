<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1AdvancedCompleteQueryResponseRecentSearchSuggestion extends \Google\Model
{
  
  public $recentSearchTime;
  
  public $score;
  
  public $suggestion;

  
  public function setRecentSearchTime($recentSearchTime)
  {
    $this->recentSearchTime = $recentSearchTime;
  }
  
  public function getRecentSearchTime()
  {
    return $this->recentSearchTime;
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


class_alias(GoogleCloudDiscoveryengineV1AdvancedCompleteQueryResponseRecentSearchSuggestion::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1AdvancedCompleteQueryResponseRecentSearchSuggestion');
