<?php


namespace Google\Service\Integrations;

class EnterpriseCrmFrontendsEventbusProtoParameterMapField extends \Google\Model
{
  protected $literalValueType = EnterpriseCrmFrontendsEventbusProtoParameterValueType::class;
  protected $literalValueDataType = '';
  
  public $referenceKey;

  
  public function setLiteralValue(EnterpriseCrmFrontendsEventbusProtoParameterValueType $literalValue)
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


class_alias(EnterpriseCrmFrontendsEventbusProtoParameterMapField::class, 'Google_Service_Integrations_EnterpriseCrmFrontendsEventbusProtoParameterMapField');
