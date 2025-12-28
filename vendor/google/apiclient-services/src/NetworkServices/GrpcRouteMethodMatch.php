<?php


namespace Google\Service\NetworkServices;

class GrpcRouteMethodMatch extends \Google\Model
{
  
  public const TYPE_TYPE_UNSPECIFIED = 'TYPE_UNSPECIFIED';
  
  public const TYPE_EXACT = 'EXACT';
  
  public const TYPE_REGULAR_EXPRESSION = 'REGULAR_EXPRESSION';
  
  public $caseSensitive;
  
  public $grpcMethod;
  
  public $grpcService;
  
  public $type;

  
  public function setCaseSensitive($caseSensitive)
  {
    $this->caseSensitive = $caseSensitive;
  }
  
  public function getCaseSensitive()
  {
    return $this->caseSensitive;
  }
  
  public function setGrpcMethod($grpcMethod)
  {
    $this->grpcMethod = $grpcMethod;
  }
  
  public function getGrpcMethod()
  {
    return $this->grpcMethod;
  }
  
  public function setGrpcService($grpcService)
  {
    $this->grpcService = $grpcService;
  }
  
  public function getGrpcService()
  {
    return $this->grpcService;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(GrpcRouteMethodMatch::class, 'Google_Service_NetworkServices_GrpcRouteMethodMatch');
