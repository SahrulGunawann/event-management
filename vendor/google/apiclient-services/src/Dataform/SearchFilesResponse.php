<?php


namespace Google\Service\Dataform;

class SearchFilesResponse extends \Google\Collection
{
  protected $collection_key = 'searchResults';
  
  public $nextPageToken;
  protected $searchResultsType = SearchResult::class;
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


class_alias(SearchFilesResponse::class, 'Google_Service_Dataform_SearchFilesResponse');
