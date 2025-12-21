<?php


namespace Google\Service\AIPlatformNotebooks;

class ServiceAccount extends \Google\Collection
{
  protected $collection_key = 'scopes';
  
  public $email;
  
  public $scopes;

  
  public function setEmail($email)
  {
    $this->email = $email;
  }
  
  public function getEmail()
  {
    return $this->email;
  }
  
  public function setScopes($scopes)
  {
    $this->scopes = $scopes;
  }
  
  public function getScopes()
  {
    return $this->scopes;
  }
}


class_alias(ServiceAccount::class, 'Google_Service_AIPlatformNotebooks_ServiceAccount');
