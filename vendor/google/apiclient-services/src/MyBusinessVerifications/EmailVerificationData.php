<?php


namespace Google\Service\MyBusinessVerifications;

class EmailVerificationData extends \Google\Model
{
  
  public $domain;
  
  public $isUserNameEditable;
  
  public $user;

  
  public function setDomain($domain)
  {
    $this->domain = $domain;
  }
  
  public function getDomain()
  {
    return $this->domain;
  }
  
  public function setIsUserNameEditable($isUserNameEditable)
  {
    $this->isUserNameEditable = $isUserNameEditable;
  }
  
  public function getIsUserNameEditable()
  {
    return $this->isUserNameEditable;
  }
  
  public function setUser($user)
  {
    $this->user = $user;
  }
  
  public function getUser()
  {
    return $this->user;
  }
}


class_alias(EmailVerificationData::class, 'Google_Service_MyBusinessVerifications_EmailVerificationData');
