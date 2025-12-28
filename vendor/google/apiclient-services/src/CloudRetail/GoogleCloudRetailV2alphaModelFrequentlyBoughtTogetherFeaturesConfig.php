<?php


namespace Google\Service\CloudRetail;

class GoogleCloudRetailV2alphaModelFrequentlyBoughtTogetherFeaturesConfig extends \Google\Model
{
  
  public const CONTEXT_PRODUCTS_TYPE_CONTEXT_PRODUCTS_TYPE_UNSPECIFIED = 'CONTEXT_PRODUCTS_TYPE_UNSPECIFIED';
  
  public const CONTEXT_PRODUCTS_TYPE_SINGLE_CONTEXT_PRODUCT = 'SINGLE_CONTEXT_PRODUCT';
  
  public const CONTEXT_PRODUCTS_TYPE_MULTIPLE_CONTEXT_PRODUCTS = 'MULTIPLE_CONTEXT_PRODUCTS';
  
  public $contextProductsType;

  
  public function setContextProductsType($contextProductsType)
  {
    $this->contextProductsType = $contextProductsType;
  }
  
  public function getContextProductsType()
  {
    return $this->contextProductsType;
  }
}


class_alias(GoogleCloudRetailV2alphaModelFrequentlyBoughtTogetherFeaturesConfig::class, 'Google_Service_CloudRetail_GoogleCloudRetailV2alphaModelFrequentlyBoughtTogetherFeaturesConfig');
