<?php


namespace Google\Service\Directory;

class UserUndelete extends \Google\Model
{
  
  public $orgUnitPath;

  
  public function setOrgUnitPath($orgUnitPath)
  {
    $this->orgUnitPath = $orgUnitPath;
  }
  
  public function getOrgUnitPath()
  {
    return $this->orgUnitPath;
  }
}


class_alias(UserUndelete::class, 'Google_Service_Directory_UserUndelete');
