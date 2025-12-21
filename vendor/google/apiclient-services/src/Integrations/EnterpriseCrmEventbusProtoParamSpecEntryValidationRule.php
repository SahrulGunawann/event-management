<?php


namespace Google\Service\Integrations;

class EnterpriseCrmEventbusProtoParamSpecEntryValidationRule extends \Google\Model
{
  protected $doubleRangeType = EnterpriseCrmEventbusProtoParamSpecEntryValidationRuleDoubleRange::class;
  protected $doubleRangeDataType = '';
  protected $intRangeType = EnterpriseCrmEventbusProtoParamSpecEntryValidationRuleIntRange::class;
  protected $intRangeDataType = '';
  protected $stringRegexType = EnterpriseCrmEventbusProtoParamSpecEntryValidationRuleStringRegex::class;
  protected $stringRegexDataType = '';

  
  public function setDoubleRange(EnterpriseCrmEventbusProtoParamSpecEntryValidationRuleDoubleRange $doubleRange)
  {
    $this->doubleRange = $doubleRange;
  }
  
  public function getDoubleRange()
  {
    return $this->doubleRange;
  }
  
  public function setIntRange(EnterpriseCrmEventbusProtoParamSpecEntryValidationRuleIntRange $intRange)
  {
    $this->intRange = $intRange;
  }
  
  public function getIntRange()
  {
    return $this->intRange;
  }
  
  public function setStringRegex(EnterpriseCrmEventbusProtoParamSpecEntryValidationRuleStringRegex $stringRegex)
  {
    $this->stringRegex = $stringRegex;
  }
  
  public function getStringRegex()
  {
    return $this->stringRegex;
  }
}


class_alias(EnterpriseCrmEventbusProtoParamSpecEntryValidationRule::class, 'Google_Service_Integrations_EnterpriseCrmEventbusProtoParamSpecEntryValidationRule');
