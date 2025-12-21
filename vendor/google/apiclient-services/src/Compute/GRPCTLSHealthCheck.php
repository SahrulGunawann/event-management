<?php


namespace Google\Service\Compute;

class GRPCTLSHealthCheck extends \Google\Model
{
  
  public const PORT_SPECIFICATION_USE_FIXED_PORT = 'USE_FIXED_PORT';
  
  public const PORT_SPECIFICATION_USE_NAMED_PORT = 'USE_NAMED_PORT';
  
  public const PORT_SPECIFICATION_USE_SERVING_PORT = 'USE_SERVING_PORT';
  
  public $grpcServiceName;
  
  public $port;
  
  public $portSpecification;

  
  public function setGrpcServiceName($grpcServiceName)
  {
    $this->grpcServiceName = $grpcServiceName;
  }
  
  public function getGrpcServiceName()
  {
    return $this->grpcServiceName;
  }
  
  public function setPort($port)
  {
    $this->port = $port;
  }
  
  public function getPort()
  {
    return $this->port;
  }
  
  public function setPortSpecification($portSpecification)
  {
    $this->portSpecification = $portSpecification;
  }
  
  public function getPortSpecification()
  {
    return $this->portSpecification;
  }
}


class_alias(GRPCTLSHealthCheck::class, 'Google_Service_Compute_GRPCTLSHealthCheck');
