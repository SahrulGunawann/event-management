<?php


namespace Google\Service\Integrations;

class EnterpriseCrmEventbusProtoBaseFunction extends \Google\Model
{
  public const FUNCTION_NAME_UNSPECIFIED = 'UNSPECIFIED';
  public const FUNCTION_NAME_NOW_IN_MILLIS = 'NOW_IN_MILLIS';
  public const FUNCTION_NAME_INT_LIST = 'INT_LIST';
  public const FUNCTION_NAME_ENVIRONMENT = 'ENVIRONMENT';
  public const FUNCTION_NAME_GET_EXECUTION_ID = 'GET_EXECUTION_ID';
  public const FUNCTION_NAME_GET_INTEGRATION_NAME = 'GET_INTEGRATION_NAME';
  public const FUNCTION_NAME_GET_REGION = 'GET_REGION';
  public const FUNCTION_NAME_GET_UUID = 'GET_UUID';
  public const FUNCTION_NAME_GET_PROJECT_ID = 'GET_PROJECT_ID';
  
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


class_alias(EnterpriseCrmEventbusProtoBaseFunction::class, 'Google_Service_Integrations_EnterpriseCrmEventbusProtoBaseFunction');
