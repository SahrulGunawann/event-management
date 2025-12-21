<?php


namespace Google\Service\AdExchangeBuyerII;

class ListBidResponsesWithoutBidsResponse extends \Google\Collection
{
  protected $collection_key = 'bidResponseWithoutBidsStatusRows';
  protected $bidResponseWithoutBidsStatusRowsType = BidResponseWithoutBidsStatusRow::class;
  protected $bidResponseWithoutBidsStatusRowsDataType = 'array';
  
  public $nextPageToken;

  
  public function setBidResponseWithoutBidsStatusRows($bidResponseWithoutBidsStatusRows)
  {
    $this->bidResponseWithoutBidsStatusRows = $bidResponseWithoutBidsStatusRows;
  }
  
  public function getBidResponseWithoutBidsStatusRows()
  {
    return $this->bidResponseWithoutBidsStatusRows;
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


class_alias(ListBidResponsesWithoutBidsResponse::class, 'Google_Service_AdExchangeBuyerII_ListBidResponsesWithoutBidsResponse');
