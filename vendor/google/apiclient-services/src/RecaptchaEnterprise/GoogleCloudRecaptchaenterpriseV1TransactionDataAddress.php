<?php


namespace Google\Service\RecaptchaEnterprise;

class GoogleCloudRecaptchaenterpriseV1TransactionDataAddress extends \Google\Collection
{
  protected $collection_key = 'address';
  
  public $address;
  
  public $administrativeArea;
  
  public $locality;
  
  public $postalCode;
  
  public $recipient;
  
  public $regionCode;

  
  public function setAddress($address)
  {
    $this->address = $address;
  }
  
  public function getAddress()
  {
    return $this->address;
  }
  
  public function setAdministrativeArea($administrativeArea)
  {
    $this->administrativeArea = $administrativeArea;
  }
  
  public function getAdministrativeArea()
  {
    return $this->administrativeArea;
  }
  
  public function setLocality($locality)
  {
    $this->locality = $locality;
  }
  
  public function getLocality()
  {
    return $this->locality;
  }
  
  public function setPostalCode($postalCode)
  {
    $this->postalCode = $postalCode;
  }
  
  public function getPostalCode()
  {
    return $this->postalCode;
  }
  
  public function setRecipient($recipient)
  {
    $this->recipient = $recipient;
  }
  
  public function getRecipient()
  {
    return $this->recipient;
  }
  
  public function setRegionCode($regionCode)
  {
    $this->regionCode = $regionCode;
  }
  
  public function getRegionCode()
  {
    return $this->regionCode;
  }
}


class_alias(GoogleCloudRecaptchaenterpriseV1TransactionDataAddress::class, 'Google_Service_RecaptchaEnterprise_GoogleCloudRecaptchaenterpriseV1TransactionDataAddress');
