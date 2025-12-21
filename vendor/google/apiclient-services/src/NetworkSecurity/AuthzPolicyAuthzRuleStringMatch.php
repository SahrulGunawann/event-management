<?php


namespace Google\Service\NetworkSecurity;

class AuthzPolicyAuthzRuleStringMatch extends \Google\Model
{
  
  public $contains;
  
  public $exact;
  
  public $ignoreCase;
  
  public $prefix;
  
  public $suffix;

  
  public function setContains($contains)
  {
    $this->contains = $contains;
  }
  
  public function getContains()
  {
    return $this->contains;
  }
  
  public function setExact($exact)
  {
    $this->exact = $exact;
  }
  
  public function getExact()
  {
    return $this->exact;
  }
  
  public function setIgnoreCase($ignoreCase)
  {
    $this->ignoreCase = $ignoreCase;
  }
  
  public function getIgnoreCase()
  {
    return $this->ignoreCase;
  }
  
  public function setPrefix($prefix)
  {
    $this->prefix = $prefix;
  }
  
  public function getPrefix()
  {
    return $this->prefix;
  }
  
  public function setSuffix($suffix)
  {
    $this->suffix = $suffix;
  }
  
  public function getSuffix()
  {
    return $this->suffix;
  }
}


class_alias(AuthzPolicyAuthzRuleStringMatch::class, 'Google_Service_NetworkSecurity_AuthzPolicyAuthzRuleStringMatch');
