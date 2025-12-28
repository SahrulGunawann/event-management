<?php


namespace Google\Service\CloudRun;

class GoogleCloudRunV2VpcAccess extends \Google\Collection
{
  
  public const EGRESS_VPC_EGRESS_UNSPECIFIED = 'VPC_EGRESS_UNSPECIFIED';
  
  public const EGRESS_ALL_TRAFFIC = 'ALL_TRAFFIC';
  
  public const EGRESS_PRIVATE_RANGES_ONLY = 'PRIVATE_RANGES_ONLY';
  protected $collection_key = 'networkInterfaces';
  
  public $connector;
  
  public $egress;
  protected $networkInterfacesType = GoogleCloudRunV2NetworkInterface::class;
  protected $networkInterfacesDataType = 'array';

  
  public function setConnector($connector)
  {
    $this->connector = $connector;
  }
  
  public function getConnector()
  {
    return $this->connector;
  }
  
  public function setEgress($egress)
  {
    $this->egress = $egress;
  }
  
  public function getEgress()
  {
    return $this->egress;
  }
  
  public function setNetworkInterfaces($networkInterfaces)
  {
    $this->networkInterfaces = $networkInterfaces;
  }
  
  public function getNetworkInterfaces()
  {
    return $this->networkInterfaces;
  }
}


class_alias(GoogleCloudRunV2VpcAccess::class, 'Google_Service_CloudRun_GoogleCloudRunV2VpcAccess');
