<?php


namespace Google\Service\AdExchangeBuyer;

class BillingInfoList extends \Google\Collection
{
  protected $collection_key = 'items';
  protected $itemsType = BillingInfo::class;
  protected $itemsDataType = 'array';
  public $kind;

  
  public function setItems($items)
  {
    $this->items = $items;
  }
  
  public function getItems()
  {
    return $this->items;
  }
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  public function getKind()
  {
    return $this->kind;
  }
}


class_alias(BillingInfoList::class, 'Google_Service_AdExchangeBuyer_BillingInfoList');
