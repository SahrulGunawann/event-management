<?php


namespace Google\Service\Datastream;

class VpcPeeringConfig extends \Google\Model
{
  
  public $subnet;
  
  public $vpc;

  
  public function setSubnet($subnet)
  {
    $this->subnet = $subnet;
  }
  
  public function getSubnet()
  {
    return $this->subnet;
  }
  
  public function setVpc($vpc)
  {
    $this->vpc = $vpc;
  }
  
  public function getVpc()
  {
    return $this->vpc;
  }
}


class_alias(VpcPeeringConfig::class, 'Google_Service_Datastream_VpcPeeringConfig');
