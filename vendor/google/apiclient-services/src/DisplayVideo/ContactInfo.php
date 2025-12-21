<?php


namespace Google\Service\DisplayVideo;

class ContactInfo extends \Google\Collection
{
  protected $collection_key = 'zipCodes';
  
  public $countryCode;
  
  public $hashedEmails;
  
  public $hashedFirstName;
  
  public $hashedLastName;
  
  public $hashedPhoneNumbers;
  
  public $zipCodes;

  
  public function setCountryCode($countryCode)
  {
    $this->countryCode = $countryCode;
  }
  
  public function getCountryCode()
  {
    return $this->countryCode;
  }
  
  public function setHashedEmails($hashedEmails)
  {
    $this->hashedEmails = $hashedEmails;
  }
  
  public function getHashedEmails()
  {
    return $this->hashedEmails;
  }
  
  public function setHashedFirstName($hashedFirstName)
  {
    $this->hashedFirstName = $hashedFirstName;
  }
  
  public function getHashedFirstName()
  {
    return $this->hashedFirstName;
  }
  
  public function setHashedLastName($hashedLastName)
  {
    $this->hashedLastName = $hashedLastName;
  }
  
  public function getHashedLastName()
  {
    return $this->hashedLastName;
  }
  
  public function setHashedPhoneNumbers($hashedPhoneNumbers)
  {
    $this->hashedPhoneNumbers = $hashedPhoneNumbers;
  }
  
  public function getHashedPhoneNumbers()
  {
    return $this->hashedPhoneNumbers;
  }
  
  public function setZipCodes($zipCodes)
  {
    $this->zipCodes = $zipCodes;
  }
  
  public function getZipCodes()
  {
    return $this->zipCodes;
  }
}


class_alias(ContactInfo::class, 'Google_Service_DisplayVideo_ContactInfo');
