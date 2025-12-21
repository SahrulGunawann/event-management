<?php


namespace Google\Service\CloudSearch;

class PhoneNumber extends \Google\Model
{
  public const TYPE_OTHER = 'OTHER';
  public const TYPE_MOBILE = 'MOBILE';
  public const TYPE_OFFICE = 'OFFICE';
  
  public $phoneNumber;
  
  public $type;

  
  public function setPhoneNumber($phoneNumber)
  {
    $this->phoneNumber = $phoneNumber;
  }
  
  public function getPhoneNumber()
  {
    return $this->phoneNumber;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(PhoneNumber::class, 'Google_Service_CloudSearch_PhoneNumber');
