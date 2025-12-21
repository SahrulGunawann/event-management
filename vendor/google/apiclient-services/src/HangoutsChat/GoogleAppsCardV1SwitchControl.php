<?php


namespace Google\Service\HangoutsChat;

class GoogleAppsCardV1SwitchControl extends \Google\Model
{
  
  public const CONTROL_TYPE_SWITCH = 'SWITCH';
  
  public const CONTROL_TYPE_CHECKBOX = 'CHECKBOX';
  
  public const CONTROL_TYPE_CHECK_BOX = 'CHECK_BOX';
  
  public $controlType;
  
  public $name;
  protected $onChangeActionType = GoogleAppsCardV1Action::class;
  protected $onChangeActionDataType = '';
  
  public $selected;
  
  public $value;

  
  public function setControlType($controlType)
  {
    $this->controlType = $controlType;
  }
  
  public function getControlType()
  {
    return $this->controlType;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setOnChangeAction(GoogleAppsCardV1Action $onChangeAction)
  {
    $this->onChangeAction = $onChangeAction;
  }
  
  public function getOnChangeAction()
  {
    return $this->onChangeAction;
  }
  
  public function setSelected($selected)
  {
    $this->selected = $selected;
  }
  
  public function getSelected()
  {
    return $this->selected;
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


class_alias(GoogleAppsCardV1SwitchControl::class, 'Google_Service_HangoutsChat_GoogleAppsCardV1SwitchControl');
