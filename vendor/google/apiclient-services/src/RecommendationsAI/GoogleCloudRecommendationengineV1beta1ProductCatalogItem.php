<?php


namespace Google\Service\RecommendationsAI;

class GoogleCloudRecommendationengineV1beta1ProductCatalogItem extends \Google\Collection
{
  
  public const STOCK_STATE_STOCK_STATE_UNSPECIFIED = 'STOCK_STATE_UNSPECIFIED';
  
  public const STOCK_STATE_IN_STOCK = 'IN_STOCK';
  
  public const STOCK_STATE_OUT_OF_STOCK = 'OUT_OF_STOCK';
  
  public const STOCK_STATE_PREORDER = 'PREORDER';
  
  public const STOCK_STATE_BACKORDER = 'BACKORDER';
  protected $collection_key = 'images';
  
  public $availableQuantity;
  
  public $canonicalProductUri;
  
  public $costs;
  
  public $currencyCode;
  protected $exactPriceType = GoogleCloudRecommendationengineV1beta1ProductCatalogItemExactPrice::class;
  protected $exactPriceDataType = '';
  protected $imagesType = GoogleCloudRecommendationengineV1beta1Image::class;
  protected $imagesDataType = 'array';
  protected $priceRangeType = GoogleCloudRecommendationengineV1beta1ProductCatalogItemPriceRange::class;
  protected $priceRangeDataType = '';
  
  public $stockState;

  
  public function setAvailableQuantity($availableQuantity)
  {
    $this->availableQuantity = $availableQuantity;
  }
  
  public function getAvailableQuantity()
  {
    return $this->availableQuantity;
  }
  
  public function setCanonicalProductUri($canonicalProductUri)
  {
    $this->canonicalProductUri = $canonicalProductUri;
  }
  
  public function getCanonicalProductUri()
  {
    return $this->canonicalProductUri;
  }
  
  public function setCosts($costs)
  {
    $this->costs = $costs;
  }
  
  public function getCosts()
  {
    return $this->costs;
  }
  
  public function setCurrencyCode($currencyCode)
  {
    $this->currencyCode = $currencyCode;
  }
  
  public function getCurrencyCode()
  {
    return $this->currencyCode;
  }
  
  public function setExactPrice(GoogleCloudRecommendationengineV1beta1ProductCatalogItemExactPrice $exactPrice)
  {
    $this->exactPrice = $exactPrice;
  }
  
  public function getExactPrice()
  {
    return $this->exactPrice;
  }
  
  public function setImages($images)
  {
    $this->images = $images;
  }
  
  public function getImages()
  {
    return $this->images;
  }
  
  public function setPriceRange(GoogleCloudRecommendationengineV1beta1ProductCatalogItemPriceRange $priceRange)
  {
    $this->priceRange = $priceRange;
  }
  
  public function getPriceRange()
  {
    return $this->priceRange;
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


class_alias(GoogleCloudRecommendationengineV1beta1ProductCatalogItem::class, 'Google_Service_RecommendationsAI_GoogleCloudRecommendationengineV1beta1ProductCatalogItem');
