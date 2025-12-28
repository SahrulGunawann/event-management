<?php


namespace Google\Service\ShoppingContent;

class ProductProductDetail extends \Google\Model
{
  
  public $attributeName;
  
  public $attributeValue;
  
  public $sectionName;

  
  public function setAttributeName($attributeName)
  {
    $this->attributeName = $attributeName;
  }
  
  public function getAttributeName()
  {
    return $this->attributeName;
  }
  
  public function setAttributeValue($attributeValue)
  {
    $this->attributeValue = $attributeValue;
  }
  
  public function getAttributeValue()
  {
    return $this->attributeValue;
  }
  
  public function setSectionName($sectionName)
  {
    $this->sectionName = $sectionName;
  }
  
  public function getSectionName()
  {
    return $this->sectionName;
  }
}


class_alias(ProductProductDetail::class, 'Google_Service_ShoppingContent_ProductProductDetail');
