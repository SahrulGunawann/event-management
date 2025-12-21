<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1CompleteQueryResponse extends \Google\Collection
{
  protected $collection_key = 'querySuggestions';
  protected $querySuggestionsType = GoogleCloudDiscoveryengineV1CompleteQueryResponseQuerySuggestion::class;
  protected $querySuggestionsDataType = 'array';
  
  public $tailMatchTriggered;

  
  public function setQuerySuggestions($querySuggestions)
  {
    $this->querySuggestions = $querySuggestions;
  }
  
  public function getQuerySuggestions()
  {
    return $this->querySuggestions;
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


class_alias(GoogleCloudDiscoveryengineV1CompleteQueryResponse::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1CompleteQueryResponse');
