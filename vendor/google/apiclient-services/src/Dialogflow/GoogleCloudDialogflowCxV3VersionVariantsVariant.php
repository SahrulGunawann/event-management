<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3VersionVariantsVariant extends \Google\Model
{
  
  public $isControlGroup;
  
  public $trafficAllocation;
  
  public $version;

  
  public function setIsControlGroup($isControlGroup)
  {
    $this->isControlGroup = $isControlGroup;
  }
  
  public function getIsControlGroup()
  {
    return $this->isControlGroup;
  }
  
  public function setTrafficAllocation($trafficAllocation)
  {
    $this->trafficAllocation = $trafficAllocation;
  }
  
  public function getTrafficAllocation()
  {
    return $this->trafficAllocation;
  }
  
  public function setVersion($version)
  {
    $this->version = $version;
  }
  
  public function getVersion()
  {
    return $this->version;
  }
}


class_alias(GoogleCloudDialogflowCxV3VersionVariantsVariant::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3VersionVariantsVariant');
