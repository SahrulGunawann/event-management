<?php


namespace Google\Service\CloudRetail;

class GoogleCloudRetailV2AttributesConfig extends \Google\Model
{
  
  public const ATTRIBUTE_CONFIG_LEVEL_ATTRIBUTE_CONFIG_LEVEL_UNSPECIFIED = 'ATTRIBUTE_CONFIG_LEVEL_UNSPECIFIED';
  
  public const ATTRIBUTE_CONFIG_LEVEL_PRODUCT_LEVEL_ATTRIBUTE_CONFIG = 'PRODUCT_LEVEL_ATTRIBUTE_CONFIG';
  
  public const ATTRIBUTE_CONFIG_LEVEL_CATALOG_LEVEL_ATTRIBUTE_CONFIG = 'CATALOG_LEVEL_ATTRIBUTE_CONFIG';
  
  public $attributeConfigLevel;
  protected $catalogAttributesType = GoogleCloudRetailV2CatalogAttribute::class;
  protected $catalogAttributesDataType = 'map';
  
  public $name;

  
  public function setAttributeConfigLevel($attributeConfigLevel)
  {
    $this->attributeConfigLevel = $attributeConfigLevel;
  }
  
  public function getAttributeConfigLevel()
  {
    return $this->attributeConfigLevel;
  }
  
  public function setCatalogAttributes($catalogAttributes)
  {
    $this->catalogAttributes = $catalogAttributes;
  }
  
  public function getCatalogAttributes()
  {
    return $this->catalogAttributes;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(GoogleCloudRetailV2AttributesConfig::class, 'Google_Service_CloudRetail_GoogleCloudRetailV2AttributesConfig');
