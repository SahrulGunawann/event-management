<?php


namespace Google\Service\Storage;

class ServiceAccount extends \Google\Model
{
  protected $internal_gapi_mappings = [
        "emailAddress" => "email_address",
  ];
  
  public $emailAddress;
  
  public $kind;

  
  public function setEmailAddress($emailAddress)
  {
    $this->emailAddress = $emailAddress;
  }
  
  public function getEmailAddress()
  {
    return $this->emailAddress;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
}


class_alias(ServiceAccount::class, 'Google_Service_Storage_ServiceAccount');
