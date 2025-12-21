<?php


namespace Google\Service\ShoppingContent;

class RegionalInventory extends \Google\Collection
{
  protected $collection_key = 'customAttributes';
  
  public $availability;
  protected $customAttributesType = CustomAttribute::class;
  protected $customAttributesDataType = 'array';
  
  public $kind;
  protected $priceType = Price::class;
  protected $priceDataType = '';
  
  public $regionId;
  protected $salePriceType = Price::class;
  protected $salePriceDataType = '';
  
  public $salePriceEffectiveDate;

  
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
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setPrice(Price $price)
  {
    $this->price = $price;
  }
  
  public function getPrice()
  {
    return $this->price;
  }
  
  public function setRegionId($regionId)
  {
    $this->regionId = $regionId;
  }
  
  public function getRegionId()
  {
    return $this->regionId;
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
}


class_alias(RegionalInventory::class, 'Google_Service_ShoppingContent_RegionalInventory');
