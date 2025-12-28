<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1alphaAnswerStepActionObservation extends \Google\Collection
{
  protected $collection_key = 'searchResults';
  protected $searchResultsType = GoogleCloudDiscoveryengineV1alphaAnswerStepActionObservationSearchResult::class;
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


class_alias(GoogleCloudDiscoveryengineV1alphaAnswerStepActionObservation::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1alphaAnswerStepActionObservation');
