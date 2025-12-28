<?php


namespace Google\Service\ShoppingContent;

class Action extends \Google\Collection
{
  protected $collection_key = 'reasons';
  protected $builtinSimpleActionType = BuiltInSimpleAction::class;
  protected $builtinSimpleActionDataType = '';
  protected $builtinUserInputActionType = BuiltInUserInputAction::class;
  protected $builtinUserInputActionDataType = '';
  
  public $buttonLabel;
  protected $externalActionType = ExternalAction::class;
  protected $externalActionDataType = '';
  
  public $isAvailable;
  protected $reasonsType = ActionReason::class;
  protected $reasonsDataType = 'array';

  
  public function setBuiltinSimpleAction(BuiltInSimpleAction $builtinSimpleAction)
  {
    $this->builtinSimpleAction = $builtinSimpleAction;
  }
  
  public function getBuiltinSimpleAction()
  {
    return $this->builtinSimpleAction;
  }
  
  public function setBuiltinUserInputAction(BuiltInUserInputAction $builtinUserInputAction)
  {
    $this->builtinUserInputAction = $builtinUserInputAction;
  }
  
  public function getBuiltinUserInputAction()
  {
    return $this->builtinUserInputAction;
  }
  
  public function setButtonLabel($buttonLabel)
  {
    $this->buttonLabel = $buttonLabel;
  }
  
  public function getButtonLabel()
  {
    return $this->buttonLabel;
  }
  
  public function setExternalAction(ExternalAction $externalAction)
  {
    $this->externalAction = $externalAction;
  }
  
  public function getExternalAction()
  {
    return $this->externalAction;
  }
  
  public function setIsAvailable($isAvailable)
  {
    $this->isAvailable = $isAvailable;
  }
  
  public function getIsAvailable()
  {
    return $this->isAvailable;
  }
  
  public function setReasons($reasons)
  {
    $this->reasons = $reasons;
  }
  
  public function getReasons()
  {
    return $this->reasons;
  }
}


class_alias(Action::class, 'Google_Service_ShoppingContent_Action');
