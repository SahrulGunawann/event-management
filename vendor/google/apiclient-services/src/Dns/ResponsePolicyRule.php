<?php


namespace Google\Service\Dns;

class ResponsePolicyRule extends \Google\Model
{
  public const BEHAVIOR_behaviorUnspecified = 'behaviorUnspecified';
  
  public const BEHAVIOR_bypassResponsePolicy = 'bypassResponsePolicy';
  
  public $behavior;
  
  public $dnsName;
  
  public $kind;
  protected $localDataType = ResponsePolicyRuleLocalData::class;
  protected $localDataDataType = '';
  
  public $ruleName;

  
  public function setBehavior($behavior)
  {
    $this->behavior = $behavior;
  }
  
  public function getBehavior()
  {
    return $this->behavior;
  }
  
  public function setDnsName($dnsName)
  {
    $this->dnsName = $dnsName;
  }
  
  public function getDnsName()
  {
    return $this->dnsName;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setLocalData(ResponsePolicyRuleLocalData $localData)
  {
    $this->localData = $localData;
  }
  
  public function getLocalData()
  {
    return $this->localData;
  }
  
  public function setRuleName($ruleName)
  {
    $this->ruleName = $ruleName;
  }
  
  public function getRuleName()
  {
    return $this->ruleName;
  }
}


class_alias(ResponsePolicyRule::class, 'Google_Service_Dns_ResponsePolicyRule');
