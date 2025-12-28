<?php


namespace Google\Service\RecommendationsAI;

class GoogleCloudRecommendationengineV1beta1ProductDetail extends \Google\Model
{
  
  public const STOCK_STATE_STOCK_STATE_UNSPECIFIED = 'STOCK_STATE_UNSPECIFIED';
  
  public const STOCK_STATE_IN_STOCK = 'IN_STOCK';
  
  public const STOCK_STATE_OUT_OF_STOCK = 'OUT_OF_STOCK';
  
  public const STOCK_STATE_PREORDER = 'PREORDER';
  
  public const STOCK_STATE_BACKORDER = 'BACKORDER';
  
  public $availableQuantity;
  
  public $currencyCode;
  
  public $displayPrice;
  
  public $id;
  protected $itemAttributesType = GoogleCloudRecommendationengineV1beta1FeatureMap::class;
  protected $itemAttributesDataType = '';
  
  public $originalPrice;
  
  public $quantity;
  
  public $stockState;

  
  public function setAvailableQuantity($availableQuantity)
  {
    $this->availableQuantity = $availableQuantity;
  }
  
  public function getAvailableQuantity()
  {
    return $this->availableQuantity;
  }
  
  public function setCurrencyCode($currencyCode)
  {
    $this->currencyCode = $currencyCode;
  }
  
  public function getCurrencyCode()
  {
    return $this->currencyCode;
  }
  
  public function setDisplayPrice($displayPrice)
  {
    $this->displayPrice = $displayPrice;
  }
  
  public function getDisplayPrice()
  {
    return $this->displayPrice;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setItemAttributes(GoogleCloudRecommendationengineV1beta1FeatureMap $itemAttributes)
  {
    $this->itemAttributes = $itemAttributes;
  }
  
  public function getItemAttributes()
  {
    return $this->itemAttributes;
  }
  
  public function setOriginalPrice($originalPrice)
  {
    $this->originalPrice = $originalPrice;
  }
  
  public function getOriginalPrice()
  {
    return $this->originalPrice;
  }
  
  public function setQuantity($quantity)
  {
    $this->quantity = $quantity;
  }
  
  public function getQuantity()
  {
    return $this->quantity;
  }
  
  public function setStockState($stockState)
  {
    $this->stockState = $stockState;
  }
  
  public function getStockState()
  {
    return $this->stockState;
  }
}


class_alias(GoogleCloudRecommendationengineV1beta1ProductDetail::class, 'Google_Service_RecommendationsAI_GoogleCloudRecommendationengineV1beta1ProductDetail');
