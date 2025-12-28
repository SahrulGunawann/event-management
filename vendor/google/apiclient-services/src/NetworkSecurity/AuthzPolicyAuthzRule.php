<?php


namespace Google\Service\NetworkSecurity;

class AuthzPolicyAuthzRule extends \Google\Model
{
  protected $fromType = AuthzPolicyAuthzRuleFrom::class;
  protected $fromDataType = '';
  protected $toType = AuthzPolicyAuthzRuleTo::class;
  protected $toDataType = '';
  
  public $when;

  
  public function setFrom(AuthzPolicyAuthzRuleFrom $from)
  {
    $this->from = $from;
  }
  
  public function getFrom()
  {
    return $this->from;
  }
  
  public function setTo(AuthzPolicyAuthzRuleTo $to)
  {
    $this->to = $to;
  }
  
  public function getTo()
  {
    return $this->to;
  }
  
  public function setWhen($when)
  {
    $this->when = $when;
  }
  
  public function getWhen()
  {
    return $this->when;
  }
}


class_alias(AuthzPolicyAuthzRule::class, 'Google_Service_NetworkSecurity_AuthzPolicyAuthzRule');
