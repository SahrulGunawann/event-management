<?php


namespace Google\Service\DataManager;

class CartData extends \Google\Collection
{
  protected $collection_key = 'items';
  protected $itemsType = Item::class;
  protected $itemsDataType = 'array';
  
  public $merchantFeedLabel;
  
  public $merchantFeedLanguageCode;
  
  public $merchantId;
  
  public $transactionDiscount;

  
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
  
  public function setMerchantFeedLanguageCode($merchantFeedLanguageCode)
  {
    $this->merchantFeedLanguageCode = $merchantFeedLanguageCode;
  }
  
  public function getMerchantFeedLanguageCode()
  {
    return $this->merchantFeedLanguageCode;
  }
  
  public function setMerchantId($merchantId)
  {
    $this->merchantId = $merchantId;
  }
  
  public function getMerchantId()
  {
    return $this->merchantId;
  }
  public function setTransactionDiscount($transactionDiscount)
  {
    $this->transactionDiscount = $transactionDiscount;
  }
  public function getTransactionDiscount()
  {
    return $this->transactionDiscount;
  }
}


class_alias(CartData::class, 'Google_Service_DataManager_CartData');
