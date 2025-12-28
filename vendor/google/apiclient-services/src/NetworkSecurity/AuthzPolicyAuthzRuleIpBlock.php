<?php


namespace Google\Service\NetworkSecurity;

class AuthzPolicyAuthzRuleIpBlock extends \Google\Model
{
  
  public $length;
  
  public $prefix;

  
  public function setLength($length)
  {
    $this->length = $length;
  }
  
  public function getLength()
  {
    return $this->length;
  }
  
  public function setPrefix($prefix)
  {
    $this->prefix = $prefix;
  }
  
  public function getPrefix()
  {
    return $this->prefix;
  }
}


class_alias(AuthzPolicyAuthzRuleIpBlock::class, 'Google_Service_NetworkSecurity_AuthzPolicyAuthzRuleIpBlock');
