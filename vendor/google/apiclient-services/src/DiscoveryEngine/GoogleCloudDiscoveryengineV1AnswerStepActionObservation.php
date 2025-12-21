<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1AnswerStepActionObservation extends \Google\Collection
{
  protected $collection_key = 'searchResults';
  protected $searchResultsType = GoogleCloudDiscoveryengineV1AnswerStepActionObservationSearchResult::class;
  protected $searchResultsDataType = 'array';

  
  public function setSearchResults($searchResults)
  {
    $this->searchResults = $searchResults;
  }
  
  public function getSearchResults()
  {
    return $this->searchResults;
  }
}


class_alias(GoogleCloudDiscoveryengineV1AnswerStepActionObservation::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1AnswerStepActionObservation');
