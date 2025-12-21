<?php


namespace Google\Service\ShoppingContent;

class TriggerActionPayload extends \Google\Model
{
  
  public $actionContext;
  protected $actionInputType = ActionInput::class;
  protected $actionInputDataType = '';

  
  public function setActionContext($actionContext)
  {
    $this->actionContext = $actionContext;
  }
  
  public function getActionContext()
  {
    return $this->actionContext;
  }
  
  public function setActionInput(ActionInput $actionInput)
  {
    $this->actionInput = $actionInput;
  }
  
  public function getActionInput()
  {
    return $this->actionInput;
  }
}


class_alias(TriggerActionPayload::class, 'Google_Service_ShoppingContent_TriggerActionPayload');
