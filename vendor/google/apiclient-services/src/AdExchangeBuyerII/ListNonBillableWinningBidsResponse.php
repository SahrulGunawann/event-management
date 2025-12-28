<?php


namespace Google\Service\AdExchangeBuyerII;

class ListNonBillableWinningBidsResponse extends \Google\Collection
{
  protected $collection_key = 'nonBillableWinningBidStatusRows';
  
  public $nextPageToken;
  protected $nonBillableWinningBidStatusRowsType = NonBillableWinningBidStatusRow::class;
  protected $nonBillableWinningBidStatusRowsDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setNonBillableWinningBidStatusRows($nonBillableWinningBidStatusRows)
  {
    $this->nonBillableWinningBidStatusRows = $nonBillableWinningBidStatusRows;
  }
  
  public function getNonBillableWinningBidStatusRows()
  {
    return $this->nonBillableWinningBidStatusRows;
  }
}


class_alias(ListNonBillableWinningBidsResponse::class, 'Google_Service_AdExchangeBuyerII_ListNonBillableWinningBidsResponse');
