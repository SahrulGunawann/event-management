<?php


namespace Google\Service\Dfareporting;

class CartDataItem extends \Google\Model
{
  
  public $itemId;
  
  public $quantity;
  
  public $unitPrice;

  
  public function setItemId($itemId)
  {
    $this->itemId = $itemId;
  }
  
  public function getItemId()
  {
    return $this->itemId;
  }
  
  public function setQuantity($quantity)
  {
    $this->quantity = $quantity;
  }
  
  public function getQuantity()
  {
    return $this->quantity;
  }
  public function setUnitPrice($unitPrice)
  {
    $this->unitPrice = $unitPrice;
  }
  public function getUnitPrice()
  {
    return $this->unitPrice;
  }
}


class_alias(CartDataItem::class, 'Google_Service_Dfareporting_CartDataItem');
