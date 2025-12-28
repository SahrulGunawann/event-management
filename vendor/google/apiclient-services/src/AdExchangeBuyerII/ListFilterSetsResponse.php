<?php


namespace Google\Service\AdExchangeBuyerII;

class ListFilterSetsResponse extends \Google\Collection
{
  protected $collection_key = 'filterSets';
  protected $filterSetsType = FilterSet::class;
  protected $filterSetsDataType = 'array';
  
  public $nextPageToken;

  
  public function setFilterSets($filterSets)
  {
    $this->filterSets = $filterSets;
  }
  
  public function getFilterSets()
  {
    return $this->filterSets;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
}


class_alias(ListFilterSetsResponse::class, 'Google_Service_AdExchangeBuyerII_ListFilterSetsResponse');
