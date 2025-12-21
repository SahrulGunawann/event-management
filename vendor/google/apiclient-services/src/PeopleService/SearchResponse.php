<?php


namespace Google\Service\PeopleService;

class SearchResponse extends \Google\Collection
{
  protected $collection_key = 'results';
  protected $resultsType = SearchResult::class;
  protected $resultsDataType = 'array';

  
  public function setResults($results)
  {
    $this->results = $results;
  }
  
  public function getResults()
  {
    return $this->results;
  }
}


class_alias(SearchResponse::class, 'Google_Service_PeopleService_SearchResponse');
