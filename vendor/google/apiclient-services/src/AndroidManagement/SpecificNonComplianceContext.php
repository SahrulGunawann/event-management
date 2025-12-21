<?php


namespace Google\Service\AndroidManagement;

class SpecificNonComplianceContext extends \Google\Model
{
  protected $defaultApplicationContextType = DefaultApplicationContext::class;
  protected $defaultApplicationContextDataType = '';
  protected $oncWifiContextType = OncWifiContext::class;
  protected $oncWifiContextDataType = '';
  protected $passwordPoliciesContextType = PasswordPoliciesContext::class;
  protected $passwordPoliciesContextDataType = '';

  
  public function setDefaultApplicationContext(DefaultApplicationContext $defaultApplicationContext)
  {
    $this->defaultApplicationContext = $defaultApplicationContext;
  }
  
  public function getDefaultApplicationContext()
  {
    return $this->defaultApplicationContext;
  }
  
  public function setOncWifiContext(OncWifiContext $oncWifiContext)
  {
    $this->oncWifiContext = $oncWifiContext;
  }
  
  public function getOncWifiContext()
  {
    return $this->oncWifiContext;
  }
  
  public function setPasswordPoliciesContext(PasswordPoliciesContext $passwordPoliciesContext)
  {
    $this->passwordPoliciesContext = $passwordPoliciesContext;
  }
  
  public function getPasswordPoliciesContext()
  {
    return $this->passwordPoliciesContext;
  }
}


class_alias(SpecificNonComplianceContext::class, 'Google_Service_AndroidManagement_SpecificNonComplianceContext');
