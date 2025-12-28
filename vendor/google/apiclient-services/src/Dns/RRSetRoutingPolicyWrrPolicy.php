<?php


namespace Google\Service\Dns;

class RRSetRoutingPolicyWrrPolicy extends \Google\Collection
{
  protected $collection_key = 'items';
  protected $itemsType = RRSetRoutingPolicyWrrPolicyWrrPolicyItem::class;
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


class_alias(RRSetRoutingPolicyWrrPolicy::class, 'Google_Service_Dns_RRSetRoutingPolicyWrrPolicy');
