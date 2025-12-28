<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1TargetServerConfig extends \Google\Model
{
  
  public const PROTOCOL_PROTOCOL_UNSPECIFIED = 'PROTOCOL_UNSPECIFIED';
  
  public const PROTOCOL_HTTP = 'HTTP';
  
  public const PROTOCOL_HTTP2 = 'HTTP2';
  
  public const PROTOCOL_GRPC_TARGET = 'GRPC_TARGET';
  
  public const PROTOCOL_GRPC = 'GRPC';
  
  public const PROTOCOL_EXTERNAL_CALLOUT = 'EXTERNAL_CALLOUT';
  
  public $enabled;
  
  public $host;
  
  public $name;
  
  public $port;
  
  public $protocol;
  protected $tlsInfoType = GoogleCloudApigeeV1TlsInfoConfig::class;
  protected $tlsInfoDataType = '';

  
  public function setEnabled($enabled)
  {
    $this->enabled = $enabled;
  }
  
  public function getEnabled()
  {
    return $this->enabled;
  }
  
  public function setHost($host)
  {
    $this->host = $host;
  }
  
  public function getHost()
  {
    return $this->host;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPort($port)
  {
    $this->port = $port;
  }
  
  public function getPort()
  {
    return $this->port;
  }
  
  public function setProtocol($protocol)
  {
    $this->protocol = $protocol;
  }
  
  public function getProtocol()
  {
    return $this->protocol;
  }
  
  public function setTlsInfo(GoogleCloudApigeeV1TlsInfoConfig $tlsInfo)
  {
    $this->tlsInfo = $tlsInfo;
  }
  
  public function getTlsInfo()
  {
    return $this->tlsInfo;
  }
}


class_alias(GoogleCloudApigeeV1TargetServerConfig::class, 'Google_Service_Apigee_GoogleCloudApigeeV1TargetServerConfig');
