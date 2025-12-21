<?php


namespace Google\Service\CloudSearch;

class RbacSubjectProto extends \Google\Model
{
  
  public $username;

  
  public function setUsername($username)
  {
    $this->username = $username;
  }
  
  public function getUsername()
  {
    return $this->username;
  }
}


class_alias(RbacSubjectProto::class, 'Google_Service_CloudSearch_RbacSubjectProto');
