<?php


namespace Google\Service\APIhub;

class GoogleCloudApihubV1SearchResourcesResponse extends \Google\Collection
{
  protected $collection_key = 'searchResults';
  
  public $nextPageToken;
  protected $searchResultsType = GoogleCloudApihubV1SearchResult::class;
  protected $searchResultsDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setSearchResults($searchResults)
  {
    $this->searchResults = $searchResults;
  }
  
  public function getSearchResults()
  {
    return $this->searchResults;
  }
}


class_alias(GoogleCloudApihubV1SearchResourcesResponse::class, 'Google_Service_APIhub_GoogleCloudApihubV1SearchResourcesResponse');
