<?php


namespace Google\Service\DisplayVideo;

class ProductFeedData extends \Google\Collection
{
  
  public const PRODUCT_MATCH_TYPE_PRODUCT_MATCH_TYPE_UNSPECIFIED = 'PRODUCT_MATCH_TYPE_UNSPECIFIED';
  
  public const PRODUCT_MATCH_TYPE_PRODUCT_MATCH_TYPE_ALL_PRODUCTS = 'PRODUCT_MATCH_TYPE_ALL_PRODUCTS';
  
  public const PRODUCT_MATCH_TYPE_PRODUCT_MATCH_TYPE_SPECIFIC_PRODUCTS = 'PRODUCT_MATCH_TYPE_SPECIFIC_PRODUCTS';
  
  public const PRODUCT_MATCH_TYPE_PRODUCT_MATCH_TYPE_CUSTOM_LABEL = 'PRODUCT_MATCH_TYPE_CUSTOM_LABEL';
  protected $collection_key = 'productMatchDimensions';
  
  public $isFeedDisabled;
  protected $productMatchDimensionsType = ProductMatchDimension::class;
  protected $productMatchDimensionsDataType = 'array';
  
  public $productMatchType;

  
  public function setIsFeedDisabled($isFeedDisabled)
  {
    $this->isFeedDisabled = $isFeedDisabled;
  }
  
  public function getIsFeedDisabled()
  {
    return $this->isFeedDisabled;
  }
  
  public function setProductMatchDimensions($productMatchDimensions)
  {
    $this->productMatchDimensions = $productMatchDimensions;
  }
  
  public function getProductMatchDimensions()
  {
    return $this->productMatchDimensions;
  }
  
  public function setProductMatchType($productMatchType)
  {
    $this->productMatchType = $productMatchType;
  }
  
  public function getProductMatchType()
  {
    return $this->productMatchType;
  }
}


class_alias(ProductFeedData::class, 'Google_Service_DisplayVideo_ProductFeedData');
