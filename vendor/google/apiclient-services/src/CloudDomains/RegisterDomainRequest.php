<?php


namespace Google\Service\CloudDomains;

class RegisterDomainRequest extends \Google\Collection
{
  protected $collection_key = 'domainNotices';
  
  public $contactNotices;
  
  public $domainNotices;
  protected $registrationType = Registration::class;
  protected $registrationDataType = '';
  
  public $validateOnly;
  protected $yearlyPriceType = Money::class;
  protected $yearlyPriceDataType = '';

  
  public function setContactNotices($contactNotices)
  {
    $this->contactNotices = $contactNotices;
  }
  
  public function getContactNotices()
  {
    return $this->contactNotices;
  }
  
  public function setDomainNotices($domainNotices)
  {
    $this->domainNotices = $domainNotices;
  }
  
  public function getDomainNotices()
  {
    return $this->domainNotices;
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


class_alias(RegisterDomainRequest::class, 'Google_Service_CloudDomains_RegisterDomainRequest');
