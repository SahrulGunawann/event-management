<?php


namespace Google\Service\Integrations;

class EnterpriseCrmEventbusProtoFunction extends \Google\Collection
{
  protected $collection_key = 'parameters';
  protected $functionTypeType = EnterpriseCrmEventbusProtoFunctionType::class;
  protected $functionTypeDataType = '';
  protected $parametersType = EnterpriseCrmEventbusProtoTransformExpression::class;
  protected $parametersDataType = 'array';

  
  public function setFunctionType(EnterpriseCrmEventbusProtoFunctionType $functionType)
  {
    $this->functionType = $functionType;
  }
  
  public function getFunctionType()
  {
    return $this->functionType;
  }
  
  public function setParameters($parameters)
  {
    $this->parameters = $parameters;
  }
  
  public function getParameters()
  {
    return $this->parameters;
  }
}


class_alias(EnterpriseCrmEventbusProtoFunction::class, 'Google_Service_Integrations_EnterpriseCrmEventbusProtoFunction');
