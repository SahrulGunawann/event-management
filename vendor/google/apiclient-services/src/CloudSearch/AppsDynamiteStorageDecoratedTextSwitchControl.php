<?php


namespace Google\Service\CloudSearch;

class AppsDynamiteStorageDecoratedTextSwitchControl extends \Google\Model
{
  
  public $controlType;
  
  public $name;
  protected $onChangeActionType = AppsDynamiteStorageAction::class;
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
  
  public function setOnChangeAction(AppsDynamiteStorageAction $onChangeAction)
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


class_alias(AppsDynamiteStorageDecoratedTextSwitchControl::class, 'Google_Service_CloudSearch_AppsDynamiteStorageDecoratedTextSwitchControl');
