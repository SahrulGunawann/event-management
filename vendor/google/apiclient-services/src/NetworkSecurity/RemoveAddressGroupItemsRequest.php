<?php


namespace Google\Service\NetworkSecurity;

class RemoveAddressGroupItemsRequest extends \Google\Collection
{
  protected $collection_key = 'items';
  
  public $items;
  
  public $requestId;

  
  public function setItems($items)
  {
    $this->items = $items;
  }
  
  public function getItems()
  {
    return $this->items;
  }
  
  public function setRequestId($requestId)
  {
    $this->requestId = $requestId;
  }
  
  public function getRequestId()
  {
    return $this->requestId;
  }
}


class_alias(RemoveAddressGroupItemsRequest::class, 'Google_Service_NetworkSecurity_RemoveAddressGroupItemsRequest');
