<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1WidgetConfigUIComponentField extends \Google\Collection
{
  protected $collection_key = 'deviceVisibility';
  
  public $deviceVisibility;
  
  public $displayTemplate;
  
  public $field;

  
  public function setDeviceVisibility($deviceVisibility)
  {
    $this->deviceVisibility = $deviceVisibility;
  }
  
  public function getDeviceVisibility()
  {
    return $this->deviceVisibility;
  }
  
  public function setDisplayTemplate($displayTemplate)
  {
    $this->displayTemplate = $displayTemplate;
  }
  
  public function getDisplayTemplate()
  {
    return $this->displayTemplate;
  }
  
  public function setField($field)
  {
    $this->field = $field;
  }
  
  public function getField()
  {
    return $this->field;
  }
}


class_alias(GoogleCloudDiscoveryengineV1WidgetConfigUIComponentField::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1WidgetConfigUIComponentField');
