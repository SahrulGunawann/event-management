<?php


namespace Google\Service\ShoppingContent;

class ActionInput extends \Google\Collection
{
  protected $collection_key = 'inputValues';
  
  public $actionFlowId;
  protected $inputValuesType = InputValue::class;
  protected $inputValuesDataType = 'array';

  
  public function setActionFlowId($actionFlowId)
  {
    $this->actionFlowId = $actionFlowId;
  }
  
  public function getActionFlowId()
  {
    return $this->actionFlowId;
  }
  
  public function setInputValues($inputValues)
  {
    $this->inputValues = $inputValues;
  }
  
  public function getInputValues()
  {
    return $this->inputValues;
  }
}


class_alias(ActionInput::class, 'Google_Service_ShoppingContent_ActionInput');
