<?php


namespace Google\Service\ChromeManagement;

class GoogleChromeManagementVersionsV1ThirdPartyProfileUser extends \Google\Model
{
  
  public $name;
  
  public $orgUnitId;

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setOrgUnitId($orgUnitId)
  {
    $this->orgUnitId = $orgUnitId;
  }
  
  public function getOrgUnitId()
  {
    return $this->orgUnitId;
  }
}


class_alias(GoogleChromeManagementVersionsV1ThirdPartyProfileUser::class, 'Google_Service_ChromeManagement_GoogleChromeManagementVersionsV1ThirdPartyProfileUser');
