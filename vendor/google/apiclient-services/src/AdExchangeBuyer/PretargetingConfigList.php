<?php


namespace Google\Service\AdExchangeBuyer;

class PretargetingConfigList extends \Google\Collection
{
  protected $collection_key = 'items';
  protected $itemsType = PretargetingConfig::class;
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


class_alias(PretargetingConfigList::class, 'Google_Service_AdExchangeBuyer_PretargetingConfigList');
