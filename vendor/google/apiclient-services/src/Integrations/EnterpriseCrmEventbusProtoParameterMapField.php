<?php


namespace Google\Service\Integrations;

class EnterpriseCrmEventbusProtoParameterMapField extends \Google\Model
{
  protected $literalValueType = EnterpriseCrmEventbusProtoParameterValueType::class;
  protected $literalValueDataType = '';
  
  public $referenceKey;

  
  public function setLiteralValue(EnterpriseCrmEventbusProtoParameterValueType $literalValue)
  {
    $this->literalValue = $literalValue;
  }
  
  public function getLiteralValue()
  {
    return $this->literalValue;
  }
  
  public function setReferenceKey($referenceKey)
  {
    $this->referenceKey = $referenceKey;
  }
  
  public function getReferenceKey()
  {
    return $this->referenceKey;
  }
}


class_alias(EnterpriseCrmEventbusProtoParameterMapField::class, 'Google_Service_Integrations_EnterpriseCrmEventbusProtoParameterMapField');
