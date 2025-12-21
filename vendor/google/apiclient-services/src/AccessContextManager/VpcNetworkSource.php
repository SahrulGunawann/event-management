<?php


namespace Google\Service\AccessContextManager;

class VpcNetworkSource extends \Google\Model
{
  protected $vpcSubnetworkType = VpcSubNetwork::class;
  protected $vpcSubnetworkDataType = '';

  
  public function setVpcSubnetwork(VpcSubNetwork $vpcSubnetwork)
  {
    $this->vpcSubnetwork = $vpcSubnetwork;
  }
  
  public function getVpcSubnetwork()
  {
    return $this->vpcSubnetwork;
  }
}


class_alias(VpcNetworkSource::class, 'Google_Service_AccessContextManager_VpcNetworkSource');
