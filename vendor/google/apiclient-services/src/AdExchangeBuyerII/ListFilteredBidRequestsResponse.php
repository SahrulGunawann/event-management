<?php


namespace Google\Service\AdExchangeBuyerII;

class ListFilteredBidRequestsResponse extends \Google\Collection
{
  protected $collection_key = 'calloutStatusRows';
  protected $calloutStatusRowsType = CalloutStatusRow::class;
  protected $calloutStatusRowsDataType = 'array';
  
  public $nextPageToken;

  
  public function setCalloutStatusRows($calloutStatusRows)
  {
    $this->calloutStatusRows = $calloutStatusRows;
  }
  
  public function getCalloutStatusRows()
  {
    return $this->calloutStatusRows;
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


class_alias(ListFilteredBidRequestsResponse::class, 'Google_Service_AdExchangeBuyerII_ListFilteredBidRequestsResponse');
