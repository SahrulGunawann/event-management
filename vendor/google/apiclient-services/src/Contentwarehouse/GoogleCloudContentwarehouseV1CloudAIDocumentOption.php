<?php


namespace Google\Service\Contentwarehouse;

class GoogleCloudContentwarehouseV1CloudAIDocumentOption extends \Google\Model
{
  
  public $customizedEntitiesPropertiesConversions;
  
  public $enableEntitiesConversions;

  
  public function setCustomizedEntitiesPropertiesConversions($customizedEntitiesPropertiesConversions)
  {
    $this->customizedEntitiesPropertiesConversions = $customizedEntitiesPropertiesConversions;
  }
  
  public function getCustomizedEntitiesPropertiesConversions()
  {
    return $this->customizedEntitiesPropertiesConversions;
  }
  
  public function setEnableEntitiesConversions($enableEntitiesConversions)
  {
    $this->enableEntitiesConversions = $enableEntitiesConversions;
  }
  
  public function getEnableEntitiesConversions()
  {
    return $this->enableEntitiesConversions;
  }
}


class_alias(GoogleCloudContentwarehouseV1CloudAIDocumentOption::class, 'Google_Service_Contentwarehouse_GoogleCloudContentwarehouseV1CloudAIDocumentOption');
