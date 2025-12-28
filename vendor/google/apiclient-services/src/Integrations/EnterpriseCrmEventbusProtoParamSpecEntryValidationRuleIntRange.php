<?php


namespace Google\Service\Integrations;

class EnterpriseCrmEventbusProtoParamSpecEntryValidationRuleIntRange extends \Google\Model
{
  
  public $max;
  
  public $min;

  
  public function setMax($max)
  {
    $this->max = $max;
  }
  
  public function getMax()
  {
    return $this->max;
  }
  
  public function setMin($min)
  {
    $this->min = $min;
  }
  
  public function getMin()
  {
    return $this->min;
  }
}


class_alias(EnterpriseCrmEventbusProtoParamSpecEntryValidationRuleIntRange::class, 'Google_Service_Integrations_EnterpriseCrmEventbusProtoParamSpecEntryValidationRuleIntRange');
