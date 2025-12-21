<?php


namespace Google\Service\CloudSearch;

class EmailAddress extends \Google\Model
{
  
  public $customType;
  
  public $emailAddress;
  
  public $emailUrl;
  
  public $primary;
  
  public $type;

  
  public function setCustomType($customType)
  {
    $this->customType = $customType;
  }
  
  public function getCustomType()
  {
    return $this->customType;
  }
  
  public function setEmailAddress($emailAddress)
  {
    $this->emailAddress = $emailAddress;
  }
  
  public function getEmailAddress()
  {
    return $this->emailAddress;
  }
  
  public function setEmailUrl($emailUrl)
  {
    $this->emailUrl = $emailUrl;
  }
  
  public function getEmailUrl()
  {
    return $this->emailUrl;
  }
  
  public function setPrimary($primary)
  {
    $this->primary = $primary;
  }
  
  public function getPrimary()
  {
    return $this->primary;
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


class_alias(EmailAddress::class, 'Google_Service_CloudSearch_EmailAddress');
