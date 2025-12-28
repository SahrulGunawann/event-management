<?php


namespace Google\Service\DatabaseMigrationService;

class VpcPeeringConnectivity extends \Google\Model
{
  
  public $vpc;

  
  public function setVpc($vpc)
  {
    $this->vpc = $vpc;
  }
  
  public function getVpc()
  {
    return $this->vpc;
  }
}


class_alias(VpcPeeringConnectivity::class, 'Google_Service_DatabaseMigrationService_VpcPeeringConnectivity');
