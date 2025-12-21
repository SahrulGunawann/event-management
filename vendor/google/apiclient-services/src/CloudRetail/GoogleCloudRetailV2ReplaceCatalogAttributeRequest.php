<?php


namespace Google\Service\CloudRetail;

class GoogleCloudRetailV2ReplaceCatalogAttributeRequest extends \Google\Model
{
  protected $catalogAttributeType = GoogleCloudRetailV2CatalogAttribute::class;
  protected $catalogAttributeDataType = '';
  
  public $updateMask;

  
  public function setCatalogAttribute(GoogleCloudRetailV2CatalogAttribute $catalogAttribute)
  {
    $this->catalogAttribute = $catalogAttribute;
  }
  
  public function getCatalogAttribute()
  {
    return $this->catalogAttribute;
  }
  
  public function setUpdateMask($updateMask)
  {
    $this->updateMask = $updateMask;
  }
  
  public function getUpdateMask()
  {
    return $this->updateMask;
  }
}


class_alias(GoogleCloudRetailV2ReplaceCatalogAttributeRequest::class, 'Google_Service_CloudRetail_GoogleCloudRetailV2ReplaceCatalogAttributeRequest');
