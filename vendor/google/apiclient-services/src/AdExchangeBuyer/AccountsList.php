<?php


namespace Google\Service\AdExchangeBuyer;

class AccountsList extends \Google\Collection
{
  protected $collection_key = 'items';
  protected $itemsType = Account::class;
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


class_alias(AccountsList::class, 'Google_Service_AdExchangeBuyer_AccountsList');
