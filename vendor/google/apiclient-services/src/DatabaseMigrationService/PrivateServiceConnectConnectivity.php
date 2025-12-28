<?php


namespace Google\Service\DatabaseMigrationService;

class PrivateServiceConnectConnectivity extends \Google\Model
{
  
  public $serviceAttachment;

  
  public function setServiceAttachment($serviceAttachment)
  {
    $this->serviceAttachment = $serviceAttachment;
  }
  
  public function getServiceAttachment()
  {
    return $this->serviceAttachment;
  }
}


class_alias(PrivateServiceConnectConnectivity::class, 'Google_Service_DatabaseMigrationService_PrivateServiceConnectConnectivity');
