<?php


namespace Google\Service\Integrations;

class EnterpriseCrmEventbusProtoBooleanFunction extends \Google\Model
{
  public const FUNCTION_NAME_UNSPECIFIED = 'UNSPECIFIED';
  public const FUNCTION_NAME_TO_JSON = 'TO_JSON';
  public const FUNCTION_NAME_NOT = 'NOT';
  public const FUNCTION_NAME_AND = 'AND';
  public const FUNCTION_NAME_NAND = 'NAND';
  public const FUNCTION_NAME_OR = 'OR';
  public const FUNCTION_NAME_XOR = 'XOR';
  public const FUNCTION_NAME_NOR = 'NOR';
  public const FUNCTION_NAME_XNOR = 'XNOR';
  public const FUNCTION_NAME_TO_STRING = 'TO_STRING';
  public const FUNCTION_NAME_EQUALS = 'EQUALS';
  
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


class_alias(EnterpriseCrmEventbusProtoBooleanFunction::class, 'Google_Service_Integrations_EnterpriseCrmEventbusProtoBooleanFunction');
