<?php


namespace Google\Service\CloudAsset;

class GoogleIdentityAccesscontextmanagerV1VpcNetworkSource extends \Google\Model
{
  protected $vpcSubnetworkType = GoogleIdentityAccesscontextmanagerV1VpcSubNetwork::class;
  protected $vpcSubnetworkDataType = '';

  
  public function setVpcSubnetwork(GoogleIdentityAccesscontextmanagerV1VpcSubNetwork $vpcSubnetwork)
  {
    $this->vpcSubnetwork = $vpcSubnetwork;
  }
  
  public function getVpcSubnetwork()
  {
    return $this->vpcSubnetwork;
  }
}


class_alias(GoogleIdentityAccesscontextmanagerV1VpcNetworkSource::class, 'Google_Service_CloudAsset_GoogleIdentityAccesscontextmanagerV1VpcNetworkSource');
