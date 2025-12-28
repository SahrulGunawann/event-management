<?php


namespace Google\Service\ShoppingContent;

class PosInventoryResponse extends \Google\Model
{
  
  public $contentLanguage;
  
  public $gtin;
  
  public $itemId;
  
  public $kind;
  
  public $pickupMethod;
  
  public $pickupSla;
  protected $priceType = Price::class;
  protected $priceDataType = '';
  
  public $quantity;
  
  public $storeCode;
  
  public $targetCountry;
  
  public $timestamp;

  
  public function setContentLanguage($contentLanguage)
  {
    $this->contentLanguage = $contentLanguage;
  }
  
  public function getContentLanguage()
  {
    return $this->contentLanguage;
  }
  
  public function setGtin($gtin)
  {
    $this->gtin = $gtin;
  }
  
  public function getGtin()
  {
    return $this->gtin;
  }
  
  public function setItemId($itemId)
  {
    $this->itemId = $itemId;
  }
  
  public function getItemId()
  {
    return $this->itemId;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setPickupMethod($pickupMethod)
  {
    $this->pickupMethod = $pickupMethod;
  }
  
  public function getPickupMethod()
  {
    return $this->pickupMethod;
  }
  
  public function setPickupSla($pickupSla)
  {
    $this->pickupSla = $pickupSla;
  }
  
  public function getPickupSla()
  {
    return $this->pickupSla;
  }
  
  public function setPrice(Price $price)
  {
    $this->price = $price;
  }
  
  public function getPrice()
  {
    return $this->price;
  }
  
  public function setQuantity($quantity)
  {
    $this->quantity = $quantity;
  }
  
  public function getQuantity()
  {
    return $this->quantity;
  }
  
  public function setStoreCode($storeCode)
  {
    $this->storeCode = $storeCode;
  }
  
  public function getStoreCode()
  {
    return $this->storeCode;
  }
  
  public function setTargetCountry($targetCountry)
  {
    $this->targetCountry = $targetCountry;
  }
  
  public function getTargetCountry()
  {
    return $this->targetCountry;
  }
  
  public function setTimestamp($timestamp)
  {
    $this->timestamp = $timestamp;
  }
  
  public function getTimestamp()
  {
    return $this->timestamp;
  }
}


class_alias(PosInventoryResponse::class, 'Google_Service_ShoppingContent_PosInventoryResponse');
