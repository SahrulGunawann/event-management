<?php


namespace Google\Service\Dns;

class RRSetRoutingPolicyGeoPolicy extends \Google\Collection
{
  protected $collection_key = 'items';
  
  public $enableFencing;
  protected $itemsType = RRSetRoutingPolicyGeoPolicyGeoPolicyItem::class;
  protected $itemsDataType = 'array';
  
  public $kind;

  
  public function setEnableFencing($enableFencing)
  {
    $this->enableFencing = $enableFencing;
  }
  
  public function getEnableFencing()
  {
    return $this->enableFencing;
  }
  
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


class_alias(RRSetRoutingPolicyGeoPolicy::class, 'Google_Service_Dns_RRSetRoutingPolicyGeoPolicy');
