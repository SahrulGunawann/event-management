<?php


namespace Google\Service\DisplayVideo;

class ListInsertionOrdersResponse extends \Google\Collection
{
  protected $collection_key = 'insertionOrders';
  protected $insertionOrdersType = InsertionOrder::class;
  protected $insertionOrdersDataType = 'array';
  
  public $nextPageToken;

  
  public function setInsertionOrders($insertionOrders)
  {
    $this->insertionOrders = $insertionOrders;
  }
  
  public function getInsertionOrders()
  {
    return $this->insertionOrders;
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


class_alias(ListInsertionOrdersResponse::class, 'Google_Service_DisplayVideo_ListInsertionOrdersResponse');
