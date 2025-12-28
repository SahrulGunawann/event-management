<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1betaAnswerStepActionObservation extends \Google\Collection
{
  protected $collection_key = 'searchResults';
  protected $searchResultsType = GoogleCloudDiscoveryengineV1betaAnswerStepActionObservationSearchResult::class;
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


class_alias(GoogleCloudDiscoveryengineV1betaAnswerStepActionObservation::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1betaAnswerStepActionObservation');
