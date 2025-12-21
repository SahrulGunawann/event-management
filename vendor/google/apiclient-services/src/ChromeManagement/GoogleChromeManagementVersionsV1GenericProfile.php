<?php


namespace Google\Service\ChromeManagement;

class GoogleChromeManagementVersionsV1GenericProfile extends \Google\Model
{
  
  public $profileAdapterConfigReference;

  
  public function setProfileAdapterConfigReference($profileAdapterConfigReference)
  {
    $this->profileAdapterConfigReference = $profileAdapterConfigReference;
  }
  
  public function getProfileAdapterConfigReference()
  {
    return $this->profileAdapterConfigReference;
  }
}


class_alias(GoogleChromeManagementVersionsV1GenericProfile::class, 'Google_Service_ChromeManagement_GoogleChromeManagementVersionsV1GenericProfile');
