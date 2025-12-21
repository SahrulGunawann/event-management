<?php


namespace Google\Service\AdExchangeBuyerII;

class ListBidMetricsResponse extends \Google\Collection
{
  protected $collection_key = 'bidMetricsRows';
  protected $bidMetricsRowsType = BidMetricsRow::class;
  protected $bidMetricsRowsDataType = 'array';
  
  public $nextPageToken;

  
  public function setBidMetricsRows($bidMetricsRows)
  {
    $this->bidMetricsRows = $bidMetricsRows;
  }
  
  public function getBidMetricsRows()
  {
    return $this->bidMetricsRows;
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


class_alias(ListBidMetricsResponse::class, 'Google_Service_AdExchangeBuyerII_ListBidMetricsResponse');
