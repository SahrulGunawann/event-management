<?php


namespace Google\Service\CloudSearch;

class AppsDynamiteSharedDateTimePicker extends \Google\Model
{
  
  public $label;
  
  public $name;
  protected $onChangeActionType = AppsDynamiteSharedAction::class;
  protected $onChangeActionDataType = '';
  public $onChangeAction;
  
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
  
  public function setOnChangeAction(AppsDynamiteSharedAction $onChangeAction)
  {
    $this->onChangeAction = $onChangeAction;
  }
  
  public function getOnChangeAction()
  {
    return $this->onChangeAction;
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


class_alias(AppsDynamiteSharedDateTimePicker::class, 'Google_Service_CloudSearch_AppsDynamiteSharedDateTimePicker');
