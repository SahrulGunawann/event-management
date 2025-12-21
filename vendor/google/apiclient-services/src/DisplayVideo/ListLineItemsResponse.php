<?php


namespace Google\Service\DisplayVideo;

class ListLineItemsResponse extends \Google\Collection
{
  protected $collection_key = 'lineItems';
  protected $lineItemsType = LineItem::class;
  protected $lineItemsDataType = 'array';
  
  public $nextPageToken;

  
  public function setLineItems($lineItems)
  {
    $this->lineItems = $lineItems;
  }
  
  public function getLineItems()
  {
    return $this->lineItems;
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


class_alias(ListLineItemsResponse::class, 'Google_Service_DisplayVideo_ListLineItemsResponse');
