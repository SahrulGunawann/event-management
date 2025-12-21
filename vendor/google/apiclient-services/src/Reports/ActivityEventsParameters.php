<?php


namespace Google\Service\Reports;

class ActivityEventsParameters extends \Google\Collection
{
  protected $collection_key = 'multiValue';
  
  public $boolValue;
  
  public $intValue;
  protected $messageValueType = ActivityEventsParametersMessageValue::class;
  protected $messageValueDataType = '';
  
  public $multiIntValue;
  protected $multiMessageValueType = ActivityEventsParametersMultiMessageValue::class;
  protected $multiMessageValueDataType = 'array';
  
  public $multiValue;
  
  public $name;
  
  public $value;

  
  public function setBoolValue($boolValue)
  {
    $this->boolValue = $boolValue;
  }
  
  public function getBoolValue()
  {
    return $this->boolValue;
  }
  
  public function setIntValue($intValue)
  {
    $this->intValue = $intValue;
  }
  
  public function getIntValue()
  {
    return $this->intValue;
  }
  
  public function setMessageValue(ActivityEventsParametersMessageValue $messageValue)
  {
    $this->messageValue = $messageValue;
  }
  
  public function getMessageValue()
  {
    return $this->messageValue;
  }
  
  public function setMultiIntValue($multiIntValue)
  {
    $this->multiIntValue = $multiIntValue;
  }
  
  public function getMultiIntValue()
  {
    return $this->multiIntValue;
  }
  
  public function setMultiMessageValue($multiMessageValue)
  {
    $this->multiMessageValue = $multiMessageValue;
  }
  
  public function getMultiMessageValue()
  {
    return $this->multiMessageValue;
  }
  
  public function setMultiValue($multiValue)
  {
    $this->multiValue = $multiValue;
  }
  
  public function getMultiValue()
  {
    return $this->multiValue;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setValue($value)
  {
    $this->value = $value;
  }
  
  public function getValue()
  {
    return $this->value;
  }
}


class_alias(ActivityEventsParameters::class, 'Google_Service_Reports_ActivityEventsParameters');
