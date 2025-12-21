<?php


namespace Google\Service\GoogleAnalyticsAdmin;

class GoogleAnalyticsAdminV1alphaPropertySummary extends \Google\Model
{
  
  public $displayName;
  
  public $parent;
  
  public $property;
  
  public $propertyType;

  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setParent($parent)
  {
    $this->parent = $parent;
  }
  
  public function getParent()
  {
    return $this->parent;
  }
  
  public function setProperty($property)
  {
    $this->property = $property;
  }
  
  public function getProperty()
  {
    return $this->property;
  }
  
  public function setPropertyType($propertyType)
  {
    $this->propertyType = $propertyType;
  }
  
  public function getPropertyType()
  {
    return $this->propertyType;
  }
}


class_alias(GoogleAnalyticsAdminV1alphaPropertySummary::class, 'Google_Service_GoogleAnalyticsAdmin_GoogleAnalyticsAdminV1alphaPropertySummary');
