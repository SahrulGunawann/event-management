<?php


namespace Google\Service\ShoppingContent;

class InputField extends \Google\Model
{
  protected $checkboxInputType = InputFieldCheckboxInput::class;
  protected $checkboxInputDataType = '';
  protected $choiceInputType = InputFieldChoiceInput::class;
  protected $choiceInputDataType = '';
  
  public $id;
  protected $labelType = TextWithTooltip::class;
  protected $labelDataType = '';
  
  public $required;
  protected $textInputType = InputFieldTextInput::class;
  protected $textInputDataType = '';

  
  public function setCheckboxInput(InputFieldCheckboxInput $checkboxInput)
  {
    $this->checkboxInput = $checkboxInput;
  }
  
  public function getCheckboxInput()
  {
    return $this->checkboxInput;
  }
  
  public function setChoiceInput(InputFieldChoiceInput $choiceInput)
  {
    $this->choiceInput = $choiceInput;
  }
  
  public function getChoiceInput()
  {
    return $this->choiceInput;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setLabel(TextWithTooltip $label)
  {
    $this->label = $label;
  }
  
  public function getLabel()
  {
    return $this->label;
  }
  
  public function setRequired($required)
  {
    $this->required = $required;
  }
  
  public function getRequired()
  {
    return $this->required;
  }
  
  public function setTextInput(InputFieldTextInput $textInput)
  {
    $this->textInput = $textInput;
  }
  
  public function getTextInput()
  {
    return $this->textInput;
  }
}


class_alias(InputField::class, 'Google_Service_ShoppingContent_InputField');
