<?php


namespace Google\Service\Compute;

class HealthCheck extends \Google\Collection
{
  public const TYPE_GRPC = 'GRPC';
  public const TYPE_GRPC_WITH_TLS = 'GRPC_WITH_TLS';
  public const TYPE_HTTP = 'HTTP';
  public const TYPE_HTTP2 = 'HTTP2';
  public const TYPE_HTTPS = 'HTTPS';
  public const TYPE_INVALID = 'INVALID';
  public const TYPE_SSL = 'SSL';
  public const TYPE_TCP = 'TCP';
  protected $collection_key = 'sourceRegions';
  
  public $checkIntervalSec;
  
  public $creationTimestamp;
  
  public $description;
  protected $grpcHealthCheckType = GRPCHealthCheck::class;
  protected $grpcHealthCheckDataType = '';
  protected $grpcTlsHealthCheckType = GRPCTLSHealthCheck::class;
  protected $grpcTlsHealthCheckDataType = '';
  
  public $healthyThreshold;
  protected $http2HealthCheckType = HTTP2HealthCheck::class;
  protected $http2HealthCheckDataType = '';
  protected $httpHealthCheckType = HTTPHealthCheck::class;
  protected $httpHealthCheckDataType = '';
  protected $httpsHealthCheckType = HTTPSHealthCheck::class;
  protected $httpsHealthCheckDataType = '';
  
  public $id;
  
  public $kind;
  protected $logConfigType = HealthCheckLogConfig::class;
  protected $logConfigDataType = '';
  
  public $name;
  
  public $region;
  
  public $selfLink;
  
  public $sourceRegions;
  protected $sslHealthCheckType = SSLHealthCheck::class;
  protected $sslHealthCheckDataType = '';
  protected $tcpHealthCheckType = TCPHealthCheck::class;
  protected $tcpHealthCheckDataType = '';
  
  public $timeoutSec;
  
  public $type;
  
  public $unhealthyThreshold;

  
  public function setCheckIntervalSec($checkIntervalSec)
  {
    $this->checkIntervalSec = $checkIntervalSec;
  }
  
  public function getCheckIntervalSec()
  {
    return $this->checkIntervalSec;
  }
  
  public function setCreationTimestamp($creationTimestamp)
  {
    $this->creationTimestamp = $creationTimestamp;
  }
  
  public function getCreationTimestamp()
  {
    return $this->creationTimestamp;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setGrpcHealthCheck(GRPCHealthCheck $grpcHealthCheck)
  {
    $this->grpcHealthCheck = $grpcHealthCheck;
  }
  
  public function getGrpcHealthCheck()
  {
    return $this->grpcHealthCheck;
  }
  
  public function setGrpcTlsHealthCheck(GRPCTLSHealthCheck $grpcTlsHealthCheck)
  {
    $this->grpcTlsHealthCheck = $grpcTlsHealthCheck;
  }
  
  public function getGrpcTlsHealthCheck()
  {
    return $this->grpcTlsHealthCheck;
  }
  
  public function setHealthyThreshold($healthyThreshold)
  {
    $this->healthyThreshold = $healthyThreshold;
  }
  
  public function getHealthyThreshold()
  {
    return $this->healthyThreshold;
  }
  
  public function setHttp2HealthCheck(HTTP2HealthCheck $http2HealthCheck)
  {
    $this->http2HealthCheck = $http2HealthCheck;
  }
  
  public function getHttp2HealthCheck()
  {
    return $this->http2HealthCheck;
  }
  
  public function setHttpHealthCheck(HTTPHealthCheck $httpHealthCheck)
  {
    $this->httpHealthCheck = $httpHealthCheck;
  }
  
  public function getHttpHealthCheck()
  {
    return $this->httpHealthCheck;
  }
  
  public function setHttpsHealthCheck(HTTPSHealthCheck $httpsHealthCheck)
  {
    $this->httpsHealthCheck = $httpsHealthCheck;
  }
  
  public function getHttpsHealthCheck()
  {
    return $this->httpsHealthCheck;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setLogConfig(HealthCheckLogConfig $logConfig)
  {
    $this->logConfig = $logConfig;
  }
  
  public function getLogConfig()
  {
    return $this->logConfig;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setRegion($region)
  {
    $this->region = $region;
  }
  
  public function getRegion()
  {
    return $this->region;
  }
  
  public function setSelfLink($selfLink)
  {
    $this->selfLink = $selfLink;
  }
  
  public function getSelfLink()
  {
    return $this->selfLink;
  }
  
  public function setSourceRegions($sourceRegions)
  {
    $this->sourceRegions = $sourceRegions;
  }
  
  public function getSourceRegions()
  {
    return $this->sourceRegions;
  }
  
  public function setSslHealthCheck(SSLHealthCheck $sslHealthCheck)
  {
    $this->sslHealthCheck = $sslHealthCheck;
  }
  
  public function getSslHealthCheck()
  {
    return $this->sslHealthCheck;
  }
  
  public function setTcpHealthCheck(TCPHealthCheck $tcpHealthCheck)
  {
    $this->tcpHealthCheck = $tcpHealthCheck;
  }
  
  public function getTcpHealthCheck()
  {
    return $this->tcpHealthCheck;
  }
  
  public function setTimeoutSec($timeoutSec)
  {
    $this->timeoutSec = $timeoutSec;
  }
  
  public function getTimeoutSec()
  {
    return $this->timeoutSec;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
  
  public function setUnhealthyThreshold($unhealthyThreshold)
  {
    $this->unhealthyThreshold = $unhealthyThreshold;
  }
  
  public function getUnhealthyThreshold()
  {
    return $this->unhealthyThreshold;
  }
}


class_alias(HealthCheck::class, 'Google_Service_Compute_HealthCheck');
