<?php


namespace Google\Service\BusinessProfilePerformance;

class ListSearchKeywordImpressionsMonthlyResponse extends \Google\Collection
{
  protected $collection_key = 'searchKeywordsCounts';
  
  public $nextPageToken;
  protected $searchKeywordsCountsType = SearchKeywordCount::class;
  protected $searchKeywordsCountsDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setSearchKeywordsCounts($searchKeywordsCounts)
  {
    $this->searchKeywordsCounts = $searchKeywordsCounts;
  }
  
  public function getSearchKeywordsCounts()
  {
    return $this->searchKeywordsCounts;
  }
}


class_alias(ListSearchKeywordImpressionsMonthlyResponse::class, 'Google_Service_BusinessProfilePerformance_ListSearchKeywordImpressionsMonthlyResponse');
