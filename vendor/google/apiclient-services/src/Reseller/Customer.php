<?php


namespace Google\Service\Reseller;

class Customer extends \Google\Model
{
  
  public const CUSTOMER_TYPE_customerTypeUnspecified = 'customerTypeUnspecified';
  
  public const CUSTOMER_TYPE_domain = 'domain';
  
  public const CUSTOMER_TYPE_team = 'team';
  
  public $alternateEmail;
  
  public $customerDomain;
  
  public $customerDomainVerified;
  
  public $customerId;
  
  public $customerType;
  
  public $kind;
  
  public $phoneNumber;
  protected $postalAddressType = Address::class;
  protected $postalAddressDataType = '';
  protected $primaryAdminType = PrimaryAdmin::class;
  protected $primaryAdminDataType = '';
  
  public $resourceUiUrl;

  
  public function setAlternateEmail($alternateEmail)
  {
    $this->alternateEmail = $alternateEmail;
  }
  
  public function getAlternateEmail()
  {
    return $this->alternateEmail;
  }
  
  public function setCustomerDomain($customerDomain)
  {
    $this->customerDomain = $customerDomain;
  }
  
  public function getCustomerDomain()
  {
    return $this->customerDomain;
  }
  
  public function setCustomerDomainVerified($customerDomainVerified)
  {
    $this->customerDomainVerified = $customerDomainVerified;
  }
  
  public function getCustomerDomainVerified()
  {
    return $this->customerDomainVerified;
  }
  
  public function setCustomerId($customerId)
  {
    $this->customerId = $customerId;
  }
  
  public function getCustomerId()
  {
    return $this->customerId;
  }
  
  public function setCustomerType($customerType)
  {
    $this->customerType = $customerType;
  }
  
  public function getCustomerType()
  {
    return $this->customerType;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setPhoneNumber($phoneNumber)
  {
    $this->phoneNumber = $phoneNumber;
  }
  
  public function getPhoneNumber()
  {
    return $this->phoneNumber;
  }
  
  public function setPostalAddress(Address $postalAddress)
  {
    $this->postalAddress = $postalAddress;
  }
  
  public function getPostalAddress()
  {
    return $this->postalAddress;
  }
  
  public function setPrimaryAdmin(PrimaryAdmin $primaryAdmin)
  {
    $this->primaryAdmin = $primaryAdmin;
  }
  
  public function getPrimaryAdmin()
  {
    return $this->primaryAdmin;
  }
  
  public function setResourceUiUrl($resourceUiUrl)
  {
    $this->resourceUiUrl = $resourceUiUrl;
  }
  
  public function getResourceUiUrl()
  {
    return $this->resourceUiUrl;
  }
}


class_alias(Customer::class, 'Google_Service_Reseller_Customer');
