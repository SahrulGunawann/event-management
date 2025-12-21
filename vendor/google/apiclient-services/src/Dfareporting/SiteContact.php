<?php


namespace Google\Service\Dfareporting;

class SiteContact extends \Google\Model
{
  public const CONTACT_TYPE_SALES_PERSON = 'SALES_PERSON';
  public const CONTACT_TYPE_TRAFFICKER = 'TRAFFICKER';
  
  public $address;
  
  public $contactType;
  
  public $email;
  
  public $firstName;
  
  public $id;
  
  public $lastName;
  
  public $phone;
  
  public $title;

  
  public function setAddress($address)
  {
    $this->address = $address;
  }
  
  public function getAddress()
  {
    return $this->address;
  }
  
  public function setContactType($contactType)
  {
    $this->contactType = $contactType;
  }
  
  public function getContactType()
  {
    return $this->contactType;
  }
  
  public function setEmail($email)
  {
    $this->email = $email;
  }
  
  public function getEmail()
  {
    return $this->email;
  }
  
  public function setFirstName($firstName)
  {
    $this->firstName = $firstName;
  }
  
  public function getFirstName()
  {
    return $this->firstName;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setLastName($lastName)
  {
    $this->lastName = $lastName;
  }
  
  public function getLastName()
  {
    return $this->lastName;
  }
  
  public function setPhone($phone)
  {
    $this->phone = $phone;
  }
  
  public function getPhone()
  {
    return $this->phone;
  }
  
  public function setTitle($title)
  {
    $this->title = $title;
  }
  
  public function getTitle()
  {
    return $this->title;
  }
}


class_alias(SiteContact::class, 'Google_Service_Dfareporting_SiteContact');
