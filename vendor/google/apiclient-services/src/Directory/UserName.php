<?php


namespace Google\Service\Directory;

class UserName extends \Google\Model
{
  
  public $displayName;
  
  public $familyName;
  
  public $fullName;
  
  public $givenName;

  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setFamilyName($familyName)
  {
    $this->familyName = $familyName;
  }
  
  public function getFamilyName()
  {
    return $this->familyName;
  }
  
  public function setFullName($fullName)
  {
    $this->fullName = $fullName;
  }
  
  public function getFullName()
  {
    return $this->fullName;
  }
  
  public function setGivenName($givenName)
  {
    $this->givenName = $givenName;
  }
  
  public function getGivenName()
  {
    return $this->givenName;
  }
}


class_alias(UserName::class, 'Google_Service_Directory_UserName');
