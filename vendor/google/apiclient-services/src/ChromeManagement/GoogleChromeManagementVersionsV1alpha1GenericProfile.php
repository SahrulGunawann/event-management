<?php


namespace Google\Service\ChromeManagement;

class GoogleChromeManagementVersionsV1alpha1GenericProfile extends \Google\Model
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


class_alias(GoogleChromeManagementVersionsV1alpha1GenericProfile::class, 'Google_Service_ChromeManagement_GoogleChromeManagementVersionsV1alpha1GenericProfile');
