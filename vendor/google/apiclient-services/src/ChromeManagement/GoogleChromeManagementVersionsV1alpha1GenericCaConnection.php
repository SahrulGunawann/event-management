<?php


namespace Google\Service\ChromeManagement;

class GoogleChromeManagementVersionsV1alpha1GenericCaConnection extends \Google\Model
{
  
  public $caConnectionAdapterConfigReference;

  
  public function setCaConnectionAdapterConfigReference($caConnectionAdapterConfigReference)
  {
    $this->caConnectionAdapterConfigReference = $caConnectionAdapterConfigReference;
  }
  
  public function getCaConnectionAdapterConfigReference()
  {
    return $this->caConnectionAdapterConfigReference;
  }
}


class_alias(GoogleChromeManagementVersionsV1alpha1GenericCaConnection::class, 'Google_Service_ChromeManagement_GoogleChromeManagementVersionsV1alpha1GenericCaConnection');
