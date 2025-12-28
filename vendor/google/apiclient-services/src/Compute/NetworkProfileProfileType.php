<?php


namespace Google\Service\Compute;

class NetworkProfileProfileType extends \Google\Model
{
  
  public const NETWORK_TYPE_RDMA = 'RDMA';
  
  public const NETWORK_TYPE_ULL = 'ULL';
  
  public const NETWORK_TYPE_VPC = 'VPC';
  
  public const RDMA_SUBTYPE_FALCON = 'FALCON';
  
  public const RDMA_SUBTYPE_ROCE = 'ROCE';
  
  public const ULL_SUBTYPE_OPERATOR = 'OPERATOR';
  
  public const ULL_SUBTYPE_PARTICIPANT = 'PARTICIPANT';
  
  public const VPC_SUBTYPE_REGIONAL = 'REGIONAL';
  
  public $networkType;
  
  public $rdmaSubtype;
  
  public $ullSubtype;
  
  public $vpcSubtype;

  
  public function setNetworkType($networkType)
  {
    $this->networkType = $networkType;
  }
  
  public function getNetworkType()
  {
    return $this->networkType;
  }
  
  public function setRdmaSubtype($rdmaSubtype)
  {
    $this->rdmaSubtype = $rdmaSubtype;
  }
  
  public function getRdmaSubtype()
  {
    return $this->rdmaSubtype;
  }
  
  public function setUllSubtype($ullSubtype)
  {
    $this->ullSubtype = $ullSubtype;
  }
  
  public function getUllSubtype()
  {
    return $this->ullSubtype;
  }
  
  public function setVpcSubtype($vpcSubtype)
  {
    $this->vpcSubtype = $vpcSubtype;
  }
  
  public function getVpcSubtype()
  {
    return $this->vpcSubtype;
  }
}


class_alias(NetworkProfileProfileType::class, 'Google_Service_Compute_NetworkProfileProfileType');
