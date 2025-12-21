<?php


namespace Google\Service\AlertCenter;

class PrimaryAdminChangedEvent extends \Google\Model
{
  
  public $domain;
  
  public $previousAdminEmail;
  
  public $updatedAdminEmail;

  
  public function setDomain($domain)
  {
    $this->domain = $domain;
  }
  
  public function getDomain()
  {
    return $this->domain;
  }
  
  public function setPreviousAdminEmail($previousAdminEmail)
  {
    $this->previousAdminEmail = $previousAdminEmail;
  }
  
  public function getPreviousAdminEmail()
  {
    return $this->previousAdminEmail;
  }
  
  public function setUpdatedAdminEmail($updatedAdminEmail)
  {
    $this->updatedAdminEmail = $updatedAdminEmail;
  }
  
  public function getUpdatedAdminEmail()
  {
    return $this->updatedAdminEmail;
  }
}


class_alias(PrimaryAdminChangedEvent::class, 'Google_Service_AlertCenter_PrimaryAdminChangedEvent');
