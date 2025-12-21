<?php


namespace Google\Service\ShoppingContent;

class ActionReason extends \Google\Model
{
  protected $actionType = Action::class;
  protected $actionDataType = '';
  
  public $detail;
  
  public $message;

  
  public function setAction(Action $action)
  {
    $this->action = $action;
  }
  
  public function getAction()
  {
    return $this->action;
  }
  
  public function setDetail($detail)
  {
    $this->detail = $detail;
  }
  
  public function getDetail()
  {
    return $this->detail;
  }
  
  public function setMessage($message)
  {
    $this->message = $message;
  }
  
  public function getMessage()
  {
    return $this->message;
  }
}


class_alias(ActionReason::class, 'Google_Service_ShoppingContent_ActionReason');
