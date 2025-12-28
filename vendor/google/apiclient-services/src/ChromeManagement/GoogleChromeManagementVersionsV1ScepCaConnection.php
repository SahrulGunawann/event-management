<?php


namespace Google\Service\ChromeManagement;

class GoogleChromeManagementVersionsV1ScepCaConnection extends \Google\Model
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


class_alias(GoogleChromeManagementVersionsV1ScepCaConnection::class, 'Google_Service_ChromeManagement_GoogleChromeManagementVersionsV1ScepCaConnection');
