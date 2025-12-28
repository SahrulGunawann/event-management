<?php


namespace Google\Service\APIhub;

class GoogleCloudApihubV1PluginActionConfig extends \Google\Model
{
  
  public const TRIGGER_MODE_TRIGGER_MODE_UNSPECIFIED = 'TRIGGER_MODE_UNSPECIFIED';
  
  public const TRIGGER_MODE_API_HUB_ON_DEMAND_TRIGGER = 'API_HUB_ON_DEMAND_TRIGGER';
  
  public const TRIGGER_MODE_API_HUB_SCHEDULE_TRIGGER = 'API_HUB_SCHEDULE_TRIGGER';
  
  public const TRIGGER_MODE_NON_API_HUB_MANAGED = 'NON_API_HUB_MANAGED';
  
  public $description;
  
  public $displayName;
  
  public $id;
  
  public $triggerMode;

  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setTriggerMode($triggerMode)
  {
    $this->triggerMode = $triggerMode;
  }
  
  public function getTriggerMode()
  {
    return $this->triggerMode;
  }
}


class_alias(GoogleCloudApihubV1PluginActionConfig::class, 'Google_Service_APIhub_GoogleCloudApihubV1PluginActionConfig');
