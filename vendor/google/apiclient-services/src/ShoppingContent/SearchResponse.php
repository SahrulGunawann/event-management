<?php


namespace Google\Service\ShoppingContent;

class SearchResponse extends \Google\Collection
{
  protected $collection_key = 'results';
  
  public $nextPageToken;
  protected $resultsType = ReportRow::class;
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


class_alias(SearchResponse::class, 'Google_Service_ShoppingContent_SearchResponse');
