<?php


namespace Google\Service\CloudSearch;

class SwitchWidget extends \Google\Model
{
  
  public $controlType;
  
  public $name;
  protected $onChangeType = FormAction::class;
  protected $onChangeDataType = '';
  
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
  
  public function setOnChange(FormAction $onChange)
  {
    $this->onChange = $onChange;
  }
  
  public function getOnChange()
  {
    return $this->onChange;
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


class_alias(SwitchWidget::class, 'Google_Service_CloudSearch_SwitchWidget');
