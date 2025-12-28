<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1AdvancedCompleteQueryResponse extends \Google\Collection
{
  protected $collection_key = 'recentSearchSuggestions';
  protected $contentSuggestionsType = GoogleCloudDiscoveryengineV1AdvancedCompleteQueryResponseContentSuggestion::class;
  protected $contentSuggestionsDataType = 'array';
  protected $peopleSuggestionsType = GoogleCloudDiscoveryengineV1AdvancedCompleteQueryResponsePersonSuggestion::class;
  protected $peopleSuggestionsDataType = 'array';
  protected $querySuggestionsType = GoogleCloudDiscoveryengineV1AdvancedCompleteQueryResponseQuerySuggestion::class;
  protected $querySuggestionsDataType = 'array';
  protected $recentSearchSuggestionsType = GoogleCloudDiscoveryengineV1AdvancedCompleteQueryResponseRecentSearchSuggestion::class;
  protected $recentSearchSuggestionsDataType = 'array';
  
  public $tailMatchTriggered;

  
  public function setContentSuggestions($contentSuggestions)
  {
    $this->contentSuggestions = $contentSuggestions;
  }
  
  public function getContentSuggestions()
  {
    return $this->contentSuggestions;
  }
  
  public function setPeopleSuggestions($peopleSuggestions)
  {
    $this->peopleSuggestions = $peopleSuggestions;
  }
  
  public function getPeopleSuggestions()
  {
    return $this->peopleSuggestions;
  }
  
  public function setQuerySuggestions($querySuggestions)
  {
    $this->querySuggestions = $querySuggestions;
  }
  
  public function getQuerySuggestions()
  {
    return $this->querySuggestions;
  }
  
  public function setRecentSearchSuggestions($recentSearchSuggestions)
  {
    $this->recentSearchSuggestions = $recentSearchSuggestions;
  }
  
  public function getRecentSearchSuggestions()
  {
    return $this->recentSearchSuggestions;
  }
  
  public function setTailMatchTriggered($tailMatchTriggered)
  {
    $this->tailMatchTriggered = $tailMatchTriggered;
  }
  
  public function getTailMatchTriggered()
  {
    return $this->tailMatchTriggered;
  }
}


class_alias(GoogleCloudDiscoveryengineV1AdvancedCompleteQueryResponse::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1AdvancedCompleteQueryResponse');
