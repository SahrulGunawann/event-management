<?php


namespace Google\Service\Integrations;

class EnterpriseCrmEventbusProtoDoubleFunction extends \Google\Model
{
  public const FUNCTION_NAME_UNSPECIFIED = 'UNSPECIFIED';
  public const FUNCTION_NAME_TO_JSON = 'TO_JSON';
  public const FUNCTION_NAME_TO_STRING = 'TO_STRING';
  public const FUNCTION_NAME_ADD = 'ADD';
  public const FUNCTION_NAME_SUBTRACT = 'SUBTRACT';
  public const FUNCTION_NAME_MULTIPLY = 'MULTIPLY';
  public const FUNCTION_NAME_DIVIDE = 'DIVIDE';
  public const FUNCTION_NAME_EXPONENT = 'EXPONENT';
  public const FUNCTION_NAME_ROUND = 'ROUND';
  public const FUNCTION_NAME_FLOOR = 'FLOOR';
  public const FUNCTION_NAME_CEIL = 'CEIL';
  public const FUNCTION_NAME_GREATER_THAN = 'GREATER_THAN';
  public const FUNCTION_NAME_LESS_THAN = 'LESS_THAN';
  public const FUNCTION_NAME_EQUALS = 'EQUALS';
  public const FUNCTION_NAME_GREATER_THAN_EQUALS = 'GREATER_THAN_EQUALS';
  public const FUNCTION_NAME_LESS_THAN_EQUALS = 'LESS_THAN_EQUALS';
  public const FUNCTION_NAME_MOD = 'MOD';
  
  public $functionName;

  
  public function setFunctionName($functionName)
  {
    $this->functionName = $functionName;
  }
  
  public function getFunctionName()
  {
    return $this->functionName;
  }
}


class_alias(EnterpriseCrmEventbusProtoDoubleFunction::class, 'Google_Service_Integrations_EnterpriseCrmEventbusProtoDoubleFunction');
