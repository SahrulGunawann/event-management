<?php


namespace Google\Service\CloudSearch;

class AppsDynamiteSharedDecoratedTextSwitchControl extends \Google\Model
{
  
  public $controlType;
  
  public $name;
  protected $onChangeActionType = AppsDynamiteSharedAction::class;
  protected $onChangeActionDataType = '';
  public $onChangeAction;
  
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
  
  public function setOnChangeAction(AppsDynamiteSharedAction $onChangeAction)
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


class_alias(AppsDynamiteSharedDecoratedTextSwitchControl::class, 'Google_Service_CloudSearch_AppsDynamiteSharedDecoratedTextSwitchControl');
