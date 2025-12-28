<?php


namespace Google\Service\DataManager;

class Item extends \Google\Collection
{
  protected $collection_key = 'additionalItemParameters';
  protected $additionalItemParametersType = ItemParameter::class;
  protected $additionalItemParametersDataType = 'array';
  
  public $itemId;
  
  public $merchantProductId;
  
  public $quantity;
  
  public $unitPrice;

  
  public function setAdditionalItemParameters($additionalItemParameters)
  {
    $this->additionalItemParameters = $additionalItemParameters;
  }
  
  public function getAdditionalItemParameters()
  {
    return $this->additionalItemParameters;
  }
  
  public function setItemId($itemId)
  {
    $this->itemId = $itemId;
  }
  
  public function getItemId()
  {
    return $this->itemId;
  }
  
  public function setMerchantProductId($merchantProductId)
  {
    $this->merchantProductId = $merchantProductId;
  }
  
  public function getMerchantProductId()
  {
    return $this->merchantProductId;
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


class_alias(Item::class, 'Google_Service_DataManager_Item');
