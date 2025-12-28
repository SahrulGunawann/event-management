<?php


namespace Google\Service\CloudSearch;

class DateTimePicker extends \Google\Model
{
  
  public $label;
  
  public $name;
  protected $onChangeType = FormAction::class;
  protected $onChangeDataType = '';
  
  public $timezoneOffsetDate;
  
  public $type;
  
  public $valueMsEpoch;

  
  public function setLabel($label)
  {
    $this->label = $label;
  }
  
  public function getLabel()
  {
    return $this->label;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setOnChange(FormAction $onChange)
  {
    $this->onChange = $onChange;
  }
  
  public function getOnChange()
  {
    return $this->onChange;
  }
  
  public function setTimezoneOffsetDate($timezoneOffsetDate)
  {
    $this->timezoneOffsetDate = $timezoneOffsetDate;
  }
  
  public function getTimezoneOffsetDate()
  {
    return $this->timezoneOffsetDate;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
  
  public function setValueMsEpoch($valueMsEpoch)
  {
    $this->valueMsEpoch = $valueMsEpoch;
  }
  
  public function getValueMsEpoch()
  {
    return $this->valueMsEpoch;
  }
}


class_alias(DateTimePicker::class, 'Google_Service_CloudSearch_DateTimePicker');
