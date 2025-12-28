<?php


namespace Google\Service\ShoppingContent;

class OrdersCreateTestReturnRequest extends \Google\Collection
{
  protected $collection_key = 'items';
  protected $itemsType = OrdersCustomBatchRequestEntryCreateTestReturnReturnItem::class;
  protected $itemsDataType = 'array';

  
  public function setItems($items)
  {
    $this->items = $items;
  }
  
  public function getItems()
  {
    return $this->items;
  }
}


class_alias(OrdersCreateTestReturnRequest::class, 'Google_Service_ShoppingContent_OrdersCreateTestReturnRequest');
