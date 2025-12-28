<?php


namespace Google\Service\AdExchangeBuyerII;

class ListCreativeStatusBreakdownByCreativeResponse extends \Google\Collection
{
  protected $collection_key = 'filteredBidCreativeRows';
  protected $filteredBidCreativeRowsType = FilteredBidCreativeRow::class;
  protected $filteredBidCreativeRowsDataType = 'array';
  
  public $nextPageToken;

  
  public function setFilteredBidCreativeRows($filteredBidCreativeRows)
  {
    $this->filteredBidCreativeRows = $filteredBidCreativeRows;
  }
  
  public function getFilteredBidCreativeRows()
  {
    return $this->filteredBidCreativeRows;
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


class_alias(ListCreativeStatusBreakdownByCreativeResponse::class, 'Google_Service_AdExchangeBuyerII_ListCreativeStatusBreakdownByCreativeResponse');
