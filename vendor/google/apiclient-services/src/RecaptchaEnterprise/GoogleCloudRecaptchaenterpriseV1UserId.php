<?php


namespace Google\Service\RecaptchaEnterprise;

class GoogleCloudRecaptchaenterpriseV1UserId extends \Google\Model
{
  
  public $email;
  
  public $phoneNumber;
  
  public $username;

  
  public function setEmail($email)
  {
    $this->email = $email;
  }
  
  public function getEmail()
  {
    return $this->email;
  }
  
  public function setPhoneNumber($phoneNumber)
  {
    $this->phoneNumber = $phoneNumber;
  }
  
  public function getPhoneNumber()
  {
    return $this->phoneNumber;
  }
  
  public function setUsername($username)
  {
    $this->username = $username;
  }
  
  public function getUsername()
  {
    return $this->username;
  }
}


class_alias(GoogleCloudRecaptchaenterpriseV1UserId::class, 'Google_Service_RecaptchaEnterprise_GoogleCloudRecaptchaenterpriseV1UserId');
