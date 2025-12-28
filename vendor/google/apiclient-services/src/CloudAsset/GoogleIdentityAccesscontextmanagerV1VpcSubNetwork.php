<?php


namespace Google\Service\CloudAsset;

class GoogleIdentityAccesscontextmanagerV1VpcSubNetwork extends \Google\Collection
{
  protected $collection_key = 'vpcIpSubnetworks';
  
  public $network;
  
  public $vpcIpSubnetworks;

  
  public function setNetwork($network)
  {
    $this->network = $network;
  }
  
  public function getNetwork()
  {
    return $this->network;
  }
  
  public function setVpcIpSubnetworks($vpcIpSubnetworks)
  {
    $this->vpcIpSubnetworks = $vpcIpSubnetworks;
  }
  
  public function getVpcIpSubnetworks()
  {
    return $this->vpcIpSubnetworks;
  }
}


class_alias(GoogleIdentityAccesscontextmanagerV1VpcSubNetwork::class, 'Google_Service_CloudAsset_GoogleIdentityAccesscontextmanagerV1VpcSubNetwork');
