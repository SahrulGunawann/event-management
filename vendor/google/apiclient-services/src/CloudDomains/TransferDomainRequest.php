<?php


namespace Google\Service\CloudDomains;

class TransferDomainRequest extends \Google\Collection
{
  protected $collection_key = 'contactNotices';
  protected $authorizationCodeType = AuthorizationCode::class;
  protected $authorizationCodeDataType = '';
  
  public $contactNotices;
  protected $registrationType = Registration::class;
  protected $registrationDataType = '';
  
  public $validateOnly;
  protected $yearlyPriceType = Money::class;
  protected $yearlyPriceDataType = '';

  
  public function setAuthorizationCode(AuthorizationCode $authorizationCode)
  {
    $this->authorizationCode = $authorizationCode;
  }
  
  public function getAuthorizationCode()
  {
    return $this->authorizationCode;
  }
  
  public function setContactNotices($contactNotices)
  {
    $this->contactNotices = $contactNotices;
  }
  
  public function getContactNotices()
  {
    return $this->contactNotices;
  }
  
  public function setRegistration(Registration $registration)
  {
    $this->registration = $registration;
  }
  
  public function getRegistration()
  {
    return $this->registration;
  }
  
  public function setValidateOnly($validateOnly)
  {
    $this->validateOnly = $validateOnly;
  }
  
  public function getValidateOnly()
  {
    return $this->validateOnly;
  }
  
  public function setYearlyPrice(Money $yearlyPrice)
  {
    $this->yearlyPrice = $yearlyPrice;
  }
  
  public function getYearlyPrice()
  {
    return $this->yearlyPrice;
  }
}


class_alias(TransferDomainRequest::class, 'Google_Service_CloudDomains_TransferDomainRequest');
