<?php


namespace Google\Service\CloudRetail;

class GoogleCloudRetailV2AddCatalogAttributeRequest extends \Google\Model
{
  protected $catalogAttributeType = GoogleCloudRetailV2CatalogAttribute::class;
  protected $catalogAttributeDataType = '';

  
  public function setCatalogAttribute(GoogleCloudRetailV2CatalogAttribute $catalogAttribute)
  {
    $this->catalogAttribute = $catalogAttribute;
  }
  
  public function getCatalogAttribute()
  {
    return $this->catalogAttribute;
  }
}


class_alias(GoogleCloudRetailV2AddCatalogAttributeRequest::class, 'Google_Service_CloudRetail_GoogleCloudRetailV2AddCatalogAttributeRequest');
