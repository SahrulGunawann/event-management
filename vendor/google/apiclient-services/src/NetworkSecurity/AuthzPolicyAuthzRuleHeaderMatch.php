<?php


namespace Google\Service\NetworkSecurity;

class AuthzPolicyAuthzRuleHeaderMatch extends \Google\Model
{
  
  public $name;
  protected $valueType = AuthzPolicyAuthzRuleStringMatch::class;
  protected $valueDataType = '';

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setValue(AuthzPolicyAuthzRuleStringMatch $value)
  {
    $this->value = $value;
  }
  
  public function getValue()
  {
    return $this->value;
  }
}


class_alias(AuthzPolicyAuthzRuleHeaderMatch::class, 'Google_Service_NetworkSecurity_AuthzPolicyAuthzRuleHeaderMatch');
