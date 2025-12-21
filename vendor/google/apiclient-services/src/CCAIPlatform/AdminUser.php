<?php


namespace Google\Service\CCAIPlatform;

class AdminUser extends \Google\Model
{
  
  public $familyName;
  
  public $givenName;

  
  public function setFamilyName($familyName)
  {
    $this->familyName = $familyName;
  }
  
  public function getFamilyName()
  {
    return $this->familyName;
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


class_alias(AdminUser::class, 'Google_Service_CCAIPlatform_AdminUser');
