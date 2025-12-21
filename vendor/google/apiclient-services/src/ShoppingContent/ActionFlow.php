<?php


namespace Google\Service\ShoppingContent;

class ActionFlow extends \Google\Collection
{
  protected $collection_key = 'inputs';
  
  public $dialogButtonLabel;
  protected $dialogCalloutType = Callout::class;
  protected $dialogCalloutDataType = '';
  protected $dialogMessageType = TextWithTooltip::class;
  protected $dialogMessageDataType = '';
  
  public $dialogTitle;
  
  public $id;
  protected $inputsType = InputField::class;
  protected $inputsDataType = 'array';
  
  public $label;

  
  public function setDialogButtonLabel($dialogButtonLabel)
  {
    $this->dialogButtonLabel = $dialogButtonLabel;
  }
  
  public function getDialogButtonLabel()
  {
    return $this->dialogButtonLabel;
  }
  
  public function setDialogCallout(Callout $dialogCallout)
  {
    $this->dialogCallout = $dialogCallout;
  }
  
  public function getDialogCallout()
  {
    return $this->dialogCallout;
  }
  
  public function setDialogMessage(TextWithTooltip $dialogMessage)
  {
    $this->dialogMessage = $dialogMessage;
  }
  
  public function getDialogMessage()
  {
    return $this->dialogMessage;
  }
  
  public function setDialogTitle($dialogTitle)
  {
    $this->dialogTitle = $dialogTitle;
  }
  
  public function getDialogTitle()
  {
    return $this->dialogTitle;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setInputs($inputs)
  {
    $this->inputs = $inputs;
  }
  
  public function getInputs()
  {
    return $this->inputs;
  }
  
  public function setLabel($label)
  {
    $this->label = $label;
  }
  
  public function getLabel()
  {
    return $this->label;
  }
}


class_alias(ActionFlow::class, 'Google_Service_ShoppingContent_ActionFlow');
