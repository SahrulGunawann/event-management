<?php


namespace Google\Service\Script;

class ScriptExecutionResult extends \Google\Model
{
  protected $returnValueType = Value::class;
  protected $returnValueDataType = '';

  
  public function setReturnValue(Value $returnValue)
  {
    $this->returnValue = $returnValue;
  }
  
  public function getReturnValue()
  {
    return $this->returnValue;
  }
}


class_alias(ScriptExecutionResult::class, 'Google_Service_Script_ScriptExecutionResult');
