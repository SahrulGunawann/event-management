<?php


namespace Google\Service\Integrations;

class EnterpriseCrmEventbusProtoBaseValue extends \Google\Model
{
  protected $baseFunctionType = EnterpriseCrmEventbusProtoFunction::class;
  protected $baseFunctionDataType = '';
  protected $literalValueType = EnterpriseCrmEventbusProtoParameterValueType::class;
  protected $literalValueDataType = '';
  
  public $referenceValue;

  
  public function setBaseFunction(EnterpriseCrmEventbusProtoFunction $baseFunction)
  {
    $this->baseFunction = $baseFunction;
  }
  
  public function getBaseFunction()
  {
    return $this->baseFunction;
  }
  
  public function setLiteralValue(EnterpriseCrmEventbusProtoParameterValueType $literalValue)
  {
    $this->literalValue = $literalValue;
  }
  
  public function getLiteralValue()
  {
    return $this->literalValue;
  }
  
  public function setReferenceValue($referenceValue)
  {
    $this->referenceValue = $referenceValue;
  }
  
  public function getReferenceValue()
  {
    return $this->referenceValue;
  }
}


class_alias(EnterpriseCrmEventbusProtoBaseValue::class, 'Google_Service_Integrations_EnterpriseCrmEventbusProtoBaseValue');
