<?php


namespace Google\Service\RecaptchaEnterprise;

class GoogleCloudRecaptchaenterpriseV1TransactionDataUser extends \Google\Model
{
  
  public $accountId;
  
  public $creationMs;
  
  public $email;
  
  public $emailVerified;
  
  public $phoneNumber;
  
  public $phoneVerified;

  
  public function setAccountId($accountId)
  {
    $this->accountId = $accountId;
  }
  
  public function getAccountId()
  {
    return $this->accountId;
  }
  
  public function setCreationMs($creationMs)
  {
    $this->creationMs = $creationMs;
  }
  
  public function getCreationMs()
  {
    return $this->creationMs;
  }
  
  public function setEmail($email)
  {
    $this->email = $email;
  }
  
  public function getEmail()
  {
    return $this->email;
  }
  
  public function setEmailVerified($emailVerified)
  {
    $this->emailVerified = $emailVerified;
  }
  
  public function getEmailVerified()
  {
    return $this->emailVerified;
  }
  
  public function setPhoneNumber($phoneNumber)
  {
    $this->phoneNumber = $phoneNumber;
  }
  
  public function getPhoneNumber()
  {
    return $this->phoneNumber;
  }
  
  public function setPhoneVerified($phoneVerified)
  {
    $this->phoneVerified = $phoneVerified;
  }
  
  public function getPhoneVerified()
  {
    return $this->phoneVerified;
  }
}


class_alias(GoogleCloudRecaptchaenterpriseV1TransactionDataUser::class, 'Google_Service_RecaptchaEnterprise_GoogleCloudRecaptchaenterpriseV1TransactionDataUser');
