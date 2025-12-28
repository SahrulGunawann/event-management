<?php


namespace Google\Service\CloudRetail;

class GoogleCloudRetailV2LocalInventory extends \Google\Collection
{
  protected $collection_key = 'fulfillmentTypes';
  protected $attributesType = GoogleCloudRetailV2CustomAttribute::class;
  protected $attributesDataType = 'map';
  
  public $fulfillmentTypes;
  
  public $placeId;
  protected $priceInfoType = GoogleCloudRetailV2PriceInfo::class;
  protected $priceInfoDataType = '';

  
  public function setAttributes($attributes)
  {
    $this->attributes = $attributes;
  }
  
  public function getAttributes()
  {
    return $this->attributes;
  }
  
  public function setFulfillmentTypes($fulfillmentTypes)
  {
    $this->fulfillmentTypes = $fulfillmentTypes;
  }
  
  public function getFulfillmentTypes()
  {
    return $this->fulfillmentTypes;
  }
  
  public function setPlaceId($placeId)
  {
    $this->placeId = $placeId;
  }
  
  public function getPlaceId()
  {
    return $this->placeId;
  }
  
  public function setPriceInfo(GoogleCloudRetailV2PriceInfo $priceInfo)
  {
    $this->priceInfo = $priceInfo;
  }
  
  public function getPriceInfo()
  {
    return $this->priceInfo;
  }
}


class_alias(GoogleCloudRetailV2LocalInventory::class, 'Google_Service_CloudRetail_GoogleCloudRetailV2LocalInventory');
