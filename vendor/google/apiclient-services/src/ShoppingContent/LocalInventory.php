<?php


namespace Google\Service\ShoppingContent;

class LocalInventory extends \Google\Collection
{
  protected $collection_key = 'customAttributes';
  
  public $availability;
  protected $customAttributesType = CustomAttribute::class;
  protected $customAttributesDataType = 'array';
  
  public $instoreProductLocation;
  
  public $kind;
  
  public $pickupMethod;
  
  public $pickupSla;
  protected $priceType = Price::class;
  protected $priceDataType = '';
  
  public $quantity;
  protected $salePriceType = Price::class;
  protected $salePriceDataType = '';
  
  public $salePriceEffectiveDate;
  
  public $storeCode;

  
  public function setAvailability($availability)
  {
    $this->availability = $availability;
  }
  
  public function getAvailability()
  {
    return $this->availability;
  }
  
  public function setCustomAttributes($customAttributes)
  {
    $this->customAttributes = $customAttributes;
  }
  
  public function getCustomAttributes()
  {
    return $this->customAttributes;
  }
  
  public function setInstoreProductLocation($instoreProductLocation)
  {
    $this->instoreProductLocation = $instoreProductLocation;
  }
  
  public function getInstoreProductLocation()
  {
    return $this->instoreProductLocation;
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
  
  public function setSalePrice(Price $salePrice)
  {
    $this->salePrice = $salePrice;
  }
  
  public function getSalePrice()
  {
    return $this->salePrice;
  }
  
  public function setSalePriceEffectiveDate($salePriceEffectiveDate)
  {
    $this->salePriceEffectiveDate = $salePriceEffectiveDate;
  }
  
  public function getSalePriceEffectiveDate()
  {
    return $this->salePriceEffectiveDate;
  }
  
  public function setStoreCode($storeCode)
  {
    $this->storeCode = $storeCode;
  }
  
  public function getStoreCode()
  {
    return $this->storeCode;
  }
}


class_alias(LocalInventory::class, 'Google_Service_ShoppingContent_LocalInventory');
