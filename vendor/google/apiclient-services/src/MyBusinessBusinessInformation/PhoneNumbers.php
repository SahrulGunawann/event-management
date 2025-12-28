<?php


namespace Google\Service\MyBusinessBusinessInformation;

class PhoneNumbers extends \Google\Collection
{
  protected $collection_key = 'additionalPhones';
  
  public $additionalPhones;
  
  public $primaryPhone;

  
  public function setAdditionalPhones($additionalPhones)
  {
    $this->additionalPhones = $additionalPhones;
  }
  
  public function getAdditionalPhones()
  {
    return $this->additionalPhones;
  }
  
  public function setPrimaryPhone($primaryPhone)
  {
    $this->primaryPhone = $primaryPhone;
  }
  
  public function getPrimaryPhone()
  {
    return $this->primaryPhone;
  }
}


class_alias(PhoneNumbers::class, 'Google_Service_MyBusinessBusinessInformation_PhoneNumbers');
