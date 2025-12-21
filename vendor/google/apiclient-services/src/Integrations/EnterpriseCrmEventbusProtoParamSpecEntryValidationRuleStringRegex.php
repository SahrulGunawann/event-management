<?php


namespace Google\Service\Integrations;

class EnterpriseCrmEventbusProtoParamSpecEntryValidationRuleStringRegex extends \Google\Model
{
  
  public $exclusive;
  
  public $regex;

  
  public function setExclusive($exclusive)
  {
    $this->exclusive = $exclusive;
  }
  
  public function getExclusive()
  {
    return $this->exclusive;
  }
  
  public function setRegex($regex)
  {
    $this->regex = $regex;
  }
  
  public function getRegex()
  {
    return $this->regex;
  }
}


class_alias(EnterpriseCrmEventbusProtoParamSpecEntryValidationRuleStringRegex::class, 'Google_Service_Integrations_EnterpriseCrmEventbusProtoParamSpecEntryValidationRuleStringRegex');
