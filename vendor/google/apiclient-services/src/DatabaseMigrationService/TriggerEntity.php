<?php


namespace Google\Service\DatabaseMigrationService;

class TriggerEntity extends \Google\Collection
{
  protected $collection_key = 'triggeringEvents';
  
  public $customFeatures;
  
  public $name;
  
  public $sqlCode;
  
  public $triggerType;
  
  public $triggeringEvents;

  
  public function setCustomFeatures($customFeatures)
  {
    $this->customFeatures = $customFeatures;
  }
  
  public function getCustomFeatures()
  {
    return $this->customFeatures;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setSqlCode($sqlCode)
  {
    $this->sqlCode = $sqlCode;
  }
  
  public function getSqlCode()
  {
    return $this->sqlCode;
  }
  
  public function setTriggerType($triggerType)
  {
    $this->triggerType = $triggerType;
  }
  
  public function getTriggerType()
  {
    return $this->triggerType;
  }
  
  public function setTriggeringEvents($triggeringEvents)
  {
    $this->triggeringEvents = $triggeringEvents;
  }
  
  public function getTriggeringEvents()
  {
    return $this->triggeringEvents;
  }
}


class_alias(TriggerEntity::class, 'Google_Service_DatabaseMigrationService_TriggerEntity');
