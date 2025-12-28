<?php


namespace Google\Service\Dfareporting;

class CartData extends \Google\Collection
{
  protected $collection_key = 'items';
  protected $itemsType = CartDataItem::class;
  protected $itemsDataType = 'array';
  
  public $merchantFeedLabel;
  
  public $merchantFeedLanguage;
  
  public $merchantId;

  
  public function setItems($items)
  {
    $this->items = $items;
  }
  
  public function getItems()
  {
    return $this->items;
  }
  
  public function setMerchantFeedLabel($merchantFeedLabel)
  {
    $this->merchantFeedLabel = $merchantFeedLabel;
  }
  
  public function getMerchantFeedLabel()
  {
    return $this->merchantFeedLabel;
  }
  
  public function setMerchantFeedLanguage($merchantFeedLanguage)
  {
    $this->merchantFeedLanguage = $merchantFeedLanguage;
  }
  
  public function getMerchantFeedLanguage()
  {
    return $this->merchantFeedLanguage;
  }
  
  public function setMerchantId($merchantId)
  {
    $this->merchantId = $merchantId;
  }
  
  public function getMerchantId()
  {
    return $this->merchantId;
  }
}


class_alias(CartData::class, 'Google_Service_Dfareporting_CartData');
