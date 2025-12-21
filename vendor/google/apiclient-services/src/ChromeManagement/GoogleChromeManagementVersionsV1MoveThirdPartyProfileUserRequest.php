<?php


namespace Google\Service\ChromeManagement;

class GoogleChromeManagementVersionsV1MoveThirdPartyProfileUserRequest extends \Google\Model
{
  
  public $destinationOrgUnit;

  
  public function setDestinationOrgUnit($destinationOrgUnit)
  {
    $this->destinationOrgUnit = $destinationOrgUnit;
  }
  
  public function getDestinationOrgUnit()
  {
    return $this->destinationOrgUnit;
  }
}


class_alias(GoogleChromeManagementVersionsV1MoveThirdPartyProfileUserRequest::class, 'Google_Service_ChromeManagement_GoogleChromeManagementVersionsV1MoveThirdPartyProfileUserRequest');
