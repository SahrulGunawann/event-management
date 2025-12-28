<?php


namespace Google\Service\NetworkSecurity;

class AuthzPolicyAuthzRulePrincipal extends \Google\Model
{
  
  public const PRINCIPAL_SELECTOR_PRINCIPAL_SELECTOR_UNSPECIFIED = 'PRINCIPAL_SELECTOR_UNSPECIFIED';
  
  public const PRINCIPAL_SELECTOR_CLIENT_CERT_URI_SAN = 'CLIENT_CERT_URI_SAN';
  
  public const PRINCIPAL_SELECTOR_CLIENT_CERT_DNS_NAME_SAN = 'CLIENT_CERT_DNS_NAME_SAN';
  
  public const PRINCIPAL_SELECTOR_CLIENT_CERT_COMMON_NAME = 'CLIENT_CERT_COMMON_NAME';
  protected $principalType = AuthzPolicyAuthzRuleStringMatch::class;
  protected $principalDataType = '';
  
  public $principalSelector;

  
  public function setPrincipal(AuthzPolicyAuthzRuleStringMatch $principal)
  {
    $this->principal = $principal;
  }
  
  public function getPrincipal()
  {
    return $this->principal;
  }
  
  public function setPrincipalSelector($principalSelector)
  {
    $this->principalSelector = $principalSelector;
  }
  
  public function getPrincipalSelector()
  {
    return $this->principalSelector;
  }
}


class_alias(AuthzPolicyAuthzRulePrincipal::class, 'Google_Service_NetworkSecurity_AuthzPolicyAuthzRulePrincipal');
