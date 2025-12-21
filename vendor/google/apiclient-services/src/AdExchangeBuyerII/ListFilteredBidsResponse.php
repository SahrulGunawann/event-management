<?php


namespace Google\Service\AdExchangeBuyerII;

class ListFilteredBidsResponse extends \Google\Collection
{
  protected $collection_key = 'creativeStatusRows';
  protected $creativeStatusRowsType = CreativeStatusRow::class;
  protected $creativeStatusRowsDataType = 'array';
  
  public $nextPageToken;

  
  public function setCreativeStatusRows($creativeStatusRows)
  {
    $this->creativeStatusRows = $creativeStatusRows;
  }
  
  public function getCreativeStatusRows()
  {
    return $this->creativeStatusRows;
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


class_alias(ListFilteredBidsResponse::class, 'Google_Service_AdExchangeBuyerII_ListFilteredBidsResponse');
