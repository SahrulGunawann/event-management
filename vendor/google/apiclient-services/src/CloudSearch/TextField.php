<?php


namespace Google\Service\CloudSearch;

class TextField extends \Google\Model
{
  protected $autoCompleteType = AutoComplete::class;
  protected $autoCompleteDataType = '';
  protected $autoCompleteCallbackType = FormAction::class;
  protected $autoCompleteCallbackDataType = '';
  
  public $autoCompleteMultipleSelections;
  
  public $hintText;
  
  public $label;
  
  public $maxLines;
  
  public $name;
  protected $onChangeType = FormAction::class;
  protected $onChangeDataType = '';
  
  public $type;
  
  public $value;

  
  public function setAutoComplete(AutoComplete $autoComplete)
  {
    $this->autoComplete = $autoComplete;
  }
  
  public function getAutoComplete()
  {
    return $this->autoComplete;
  }
  
  public function setAutoCompleteCallback(FormAction $autoCompleteCallback)
  {
    $this->autoCompleteCallback = $autoCompleteCallback;
  }
  
  public function getAutoCompleteCallback()
  {
    return $this->autoCompleteCallback;
  }
  
  public function setAutoCompleteMultipleSelections($autoCompleteMultipleSelections)
  {
    $this->autoCompleteMultipleSelections = $autoCompleteMultipleSelections;
  }
  
  public function getAutoCompleteMultipleSelections()
  {
    return $this->autoCompleteMultipleSelections;
  }
  
  public function setHintText($hintText)
  {
    $this->hintText = $hintText;
  }
  
  public function getHintText()
  {
    return $this->hintText;
  }
  
  public function setLabel($label)
  {
    $this->label = $label;
  }
  
  public function getLabel()
  {
    return $this->label;
  }
  
  public function setMaxLines($maxLines)
  {
    $this->maxLines = $maxLines;
  }
  
  public function getMaxLines()
  {
    return $this->maxLines;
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
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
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


class_alias(TextField::class, 'Google_Service_CloudSearch_TextField');
