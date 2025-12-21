<?php


namespace Google\Service\CloudRetail;

class GoogleCloudRetailV2PinControlMetadataProductPins extends \Google\Collection
{
  protected $collection_key = 'productId';
  
  public $productId;

  
  public function setProductId($productId)
  {
    $this->productId = $productId;
  }
  
  public function getProductId()
  {
    return $this->productId;
  }
}


class_alias(GoogleCloudRetailV2PinControlMetadataProductPins::class, 'Google_Service_CloudRetail_GoogleCloudRetailV2PinControlMetadataProductPins');
