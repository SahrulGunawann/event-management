<?php


namespace Google\Service\Compute;

class GRPCHealthCheck extends \Google\Model
{
  
  public const PORT_SPECIFICATION_USE_FIXED_PORT = 'USE_FIXED_PORT';
  
  public const PORT_SPECIFICATION_USE_NAMED_PORT = 'USE_NAMED_PORT';
  
  public const PORT_SPECIFICATION_USE_SERVING_PORT = 'USE_SERVING_PORT';
  
  public $grpcServiceName;
  
  public $port;
  
  public $portName;
  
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
  
  public function setPortName($portName)
  {
    $this->portName = $portName;
  }
  
  public function getPortName()
  {
    return $this->portName;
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


class_alias(GRPCHealthCheck::class, 'Google_Service_Compute_GRPCHealthCheck');
