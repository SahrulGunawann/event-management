<?php


namespace Google\Service\CloudSearch;

class LdapUserProto extends \Google\Model
{
  
  public $userName;

  
  public function setUserName($userName)
  {
    $this->userName = $userName;
  }
  
  public function getUserName()
  {
    return $this->userName;
  }
}


class_alias(LdapUserProto::class, 'Google_Service_CloudSearch_LdapUserProto');
