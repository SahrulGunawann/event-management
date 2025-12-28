<?php


namespace Google\Service\AndroidManagement;

class PasswordPoliciesContext extends \Google\Model
{
  
  public const PASSWORD_POLICY_SCOPE_SCOPE_UNSPECIFIED = 'SCOPE_UNSPECIFIED';
  
  public const PASSWORD_POLICY_SCOPE_SCOPE_DEVICE = 'SCOPE_DEVICE';
  
  public const PASSWORD_POLICY_SCOPE_SCOPE_PROFILE = 'SCOPE_PROFILE';
  
  public $passwordPolicyScope;

  
  public function setPasswordPolicyScope($passwordPolicyScope)
  {
    $this->passwordPolicyScope = $passwordPolicyScope;
  }
  
  public function getPasswordPolicyScope()
  {
    return $this->passwordPolicyScope;
  }
}


class_alias(PasswordPoliciesContext::class, 'Google_Service_AndroidManagement_PasswordPoliciesContext');
