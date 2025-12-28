<?php


namespace Google\Service\CloudControlsPartnerService;

class Customer extends \Google\Model
{
  protected $customerOnboardingStateType = CustomerOnboardingState::class;
  protected $customerOnboardingStateDataType = '';
  
  public $displayName;
  
  public $isOnboarded;
  
  public $name;
  
  public $organizationDomain;

  
  public function setCustomerOnboardingState(CustomerOnboardingState $customerOnboardingState)
  {
    $this->customerOnboardingState = $customerOnboardingState;
  }
  
  public function getCustomerOnboardingState()
  {
    return $this->customerOnboardingState;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setIsOnboarded($isOnboarded)
  {
    $this->isOnboarded = $isOnboarded;
  }
  
  public function getIsOnboarded()
  {
    return $this->isOnboarded;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setOrganizationDomain($organizationDomain)
  {
    $this->organizationDomain = $organizationDomain;
  }
  
  public function getOrganizationDomain()
  {
    return $this->organizationDomain;
  }
}


class_alias(Customer::class, 'Google_Service_CloudControlsPartnerService_Customer');
