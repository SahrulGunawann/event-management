<?php


namespace Google\Service\CloudDomains;

class Contact extends \Google\Model
{
  
  public $email;
  
  public $faxNumber;
  
  public $phoneNumber;
  protected $postalAddressType = PostalAddress::class;
  protected $postalAddressDataType = '';

  
  public function setEmail($email)
  {
    $this->email = $email;
  }
  
  public function getEmail()
  {
    return $this->email;
  }
  
  public function setFaxNumber($faxNumber)
  {
    $this->faxNumber = $faxNumber;
  }
  
  public function getFaxNumber()
  {
    return $this->faxNumber;
  }
  
  public function setPhoneNumber($phoneNumber)
  {
    $this->phoneNumber = $phoneNumber;
  }
  
  public function getPhoneNumber()
  {
    return $this->phoneNumber;
  }
  
  public function setPostalAddress(PostalAddress $postalAddress)
  {
    $this->postalAddress = $postalAddress;
  }
  
  public function getPostalAddress()
  {
    return $this->postalAddress;
  }
}


class_alias(Contact::class, 'Google_Service_CloudDomains_Contact');
