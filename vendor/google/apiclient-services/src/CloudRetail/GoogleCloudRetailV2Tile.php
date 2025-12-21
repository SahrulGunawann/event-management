<?php


namespace Google\Service\CloudRetail;

class GoogleCloudRetailV2Tile extends \Google\Model
{
  protected $productAttributeIntervalType = GoogleCloudRetailV2ProductAttributeInterval::class;
  protected $productAttributeIntervalDataType = '';
  protected $productAttributeValueType = GoogleCloudRetailV2ProductAttributeValue::class;
  protected $productAttributeValueDataType = '';
  
  public $representativeProductId;

  
  public function setProductAttributeInterval(GoogleCloudRetailV2ProductAttributeInterval $productAttributeInterval)
  {
    $this->productAttributeInterval = $productAttributeInterval;
  }
  
  public function getProductAttributeInterval()
  {
    return $this->productAttributeInterval;
  }
  
  public function setProductAttributeValue(GoogleCloudRetailV2ProductAttributeValue $productAttributeValue)
  {
    $this->productAttributeValue = $productAttributeValue;
  }
  
  public function getProductAttributeValue()
  {
    return $this->productAttributeValue;
  }
  
  public function setRepresentativeProductId($representativeProductId)
  {
    $this->representativeProductId = $representativeProductId;
  }
  
  public function getRepresentativeProductId()
  {
    return $this->representativeProductId;
  }
}


class_alias(GoogleCloudRetailV2Tile::class, 'Google_Service_CloudRetail_GoogleCloudRetailV2Tile');
