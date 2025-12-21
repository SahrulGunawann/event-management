<?php


namespace Google\Service\CloudAsset;

class SearchAllResourcesResponse extends \Google\Collection
{
  protected $collection_key = 'results';
  
  public $nextPageToken;
  protected $resultsType = ResourceSearchResult::class;
  protected $resultsDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setResults($results)
  {
    $this->results = $results;
  }
  
  public function getResults()
  {
    return $this->results;
  }
}


class_alias(SearchAllResourcesResponse::class, 'Google_Service_CloudAsset_SearchAllResourcesResponse');
