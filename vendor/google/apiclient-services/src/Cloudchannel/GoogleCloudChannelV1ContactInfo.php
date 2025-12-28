<?php


namespace Google\Service\Cloudchannel;

class GoogleCloudChannelV1ContactInfo extends \Google\Model
{
  
  public $displayName;
  
  public $email;
  
  public $firstName;
  
  public $lastName;
  
  public $phone;
  
  public $title;

  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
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


class_alias(GoogleCloudChannelV1ContactInfo::class, 'Google_Service_Cloudchannel_GoogleCloudChannelV1ContactInfo');
