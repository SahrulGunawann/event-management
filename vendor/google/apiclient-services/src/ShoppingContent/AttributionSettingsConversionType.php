<?php


namespace Google\Service\ShoppingContent;

class AttributionSettingsConversionType extends \Google\Model
{
  
  public $includeInReporting;
  
  public $name;

  
  public function setIncludeInReporting($includeInReporting)
  {
    $this->includeInReporting = $includeInReporting;
  }
  
  public function getIncludeInReporting()
  {
    return $this->includeInReporting;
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


class_alias(AttributionSettingsConversionType::class, 'Google_Service_ShoppingContent_AttributionSettingsConversionType');
