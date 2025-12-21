<?php


namespace Google\Service\ShoppingContent;

class InputFieldChoiceInputChoiceInputOption extends \Google\Model
{
  protected $additionalInputType = InputField::class;
  protected $additionalInputDataType = '';
  
  public $id;
  protected $labelType = TextWithTooltip::class;
  protected $labelDataType = '';

  
  public function setAdditionalInput(InputField $additionalInput)
  {
    $this->additionalInput = $additionalInput;
  }
  
  public function getAdditionalInput()
  {
    return $this->additionalInput;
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
}


class_alias(InputFieldChoiceInputChoiceInputOption::class, 'Google_Service_ShoppingContent_InputFieldChoiceInputChoiceInputOption');
