<?php


namespace Google\Service\ShoppingContent;

class MinimumOrderValueTableStoreCodeSetWithMov extends \Google\Collection
{
  protected $collection_key = 'storeCodes';
  
  public $storeCodes;
  protected $valueType = Price::class;
  protected $valueDataType = '';

  
  public function setStoreCodes($storeCodes)
  {
    $this->storeCodes = $storeCodes;
  }
  
  public function getStoreCodes()
  {
    return $this->storeCodes;
  }
  
  public function setValue(Price $value)
  {
    $this->value = $value;
  }
  
  public function getValue()
  {
    return $this->value;
  }
}


class_alias(MinimumOrderValueTableStoreCodeSetWithMov::class, 'Google_Service_ShoppingContent_MinimumOrderValueTableStoreCodeSetWithMov');
