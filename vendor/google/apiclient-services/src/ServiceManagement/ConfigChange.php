<?php


namespace Google\Service\ServiceManagement;

class ConfigChange extends \Google\Collection
{
  
  public const CHANGE_TYPE_CHANGE_TYPE_UNSPECIFIED = 'CHANGE_TYPE_UNSPECIFIED';
  
  public const CHANGE_TYPE_ADDED = 'ADDED';
  
  public const CHANGE_TYPE_REMOVED = 'REMOVED';
  
  public const CHANGE_TYPE_MODIFIED = 'MODIFIED';
  protected $collection_key = 'advices';
  protected $advicesType = Advice::class;
  protected $advicesDataType = 'array';
  
  public $changeType;
  
  public $element;
  
  public $newValue;
  
  public $oldValue;

  
  public function setAdvices($advices)
  {
    $this->advices = $advices;
  }
  
  public function getAdvices()
  {
    return $this->advices;
  }
  
  public function setChangeType($changeType)
  {
    $this->changeType = $changeType;
  }
  
  public function getChangeType()
  {
    return $this->changeType;
  }
  
  public function setElement($element)
  {
    $this->element = $element;
  }
  
  public function getElement()
  {
    return $this->element;
  }
  
  public function setNewValue($newValue)
  {
    $this->newValue = $newValue;
  }
  
  public function getNewValue()
  {
    return $this->newValue;
  }
  
  public function setOldValue($oldValue)
  {
    $this->oldValue = $oldValue;
  }
  
  public function getOldValue()
  {
    return $this->oldValue;
  }
}


class_alias(ConfigChange::class, 'Google_Service_ServiceManagement_ConfigChange');
