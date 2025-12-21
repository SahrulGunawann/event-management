<?php


namespace Google\Service\ShoppingContent;

class InputValue extends \Google\Model
{
  protected $checkboxInputValueType = InputValueCheckboxInputValue::class;
  protected $checkboxInputValueDataType = '';
  protected $choiceInputValueType = InputValueChoiceInputValue::class;
  protected $choiceInputValueDataType = '';
  
  public $inputFieldId;
  protected $textInputValueType = InputValueTextInputValue::class;
  protected $textInputValueDataType = '';

  
  public function setCheckboxInputValue(InputValueCheckboxInputValue $checkboxInputValue)
  {
    $this->checkboxInputValue = $checkboxInputValue;
  }
  
  public function getCheckboxInputValue()
  {
    return $this->checkboxInputValue;
  }
  
  public function setChoiceInputValue(InputValueChoiceInputValue $choiceInputValue)
  {
    $this->choiceInputValue = $choiceInputValue;
  }
  
  public function getChoiceInputValue()
  {
    return $this->choiceInputValue;
  }
  
  public function setInputFieldId($inputFieldId)
  {
    $this->inputFieldId = $inputFieldId;
  }
  
  public function getInputFieldId()
  {
    return $this->inputFieldId;
  }
  
  public function setTextInputValue(InputValueTextInputValue $textInputValue)
  {
    $this->textInputValue = $textInputValue;
  }
  
  public function getTextInputValue()
  {
    return $this->textInputValue;
  }
}


class_alias(InputValue::class, 'Google_Service_ShoppingContent_InputValue');
