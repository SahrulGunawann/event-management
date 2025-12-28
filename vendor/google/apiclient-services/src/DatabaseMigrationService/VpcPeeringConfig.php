<?php


namespace Google\Service\DatabaseMigrationService;

class VpcPeeringConfig extends \Google\Model
{
  
  public $subnet;
  
  public $vpcName;

  
  public function setSubnet($subnet)
  {
    $this->subnet = $subnet;
  }
  
  public function getSubnet()
  {
    return $this->subnet;
  }
  
  public function setVpcName($vpcName)
  {
    $this->vpcName = $vpcName;
  }
  
  public function getVpcName()
  {
    return $this->vpcName;
  }
}


class_alias(VpcPeeringConfig::class, 'Google_Service_DatabaseMigrationService_VpcPeeringConfig');
