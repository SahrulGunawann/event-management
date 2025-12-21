<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1TargetServer extends \Google\Model
{
  
  public const PROTOCOL_PROTOCOL_UNSPECIFIED = 'PROTOCOL_UNSPECIFIED';
  
  public const PROTOCOL_HTTP = 'HTTP';
  
  public const PROTOCOL_HTTP2 = 'HTTP2';
  
  public const PROTOCOL_GRPC_TARGET = 'GRPC_TARGET';
  
  public const PROTOCOL_GRPC = 'GRPC';
  
  public const PROTOCOL_EXTERNAL_CALLOUT = 'EXTERNAL_CALLOUT';
  
  public $description;
  
  public $host;
  
  public $isEnabled;
  
  public $name;
  
  public $port;
  
  public $protocol;
  protected $sSLInfoType = GoogleCloudApigeeV1TlsInfo::class;
  protected $sSLInfoDataType = '';

  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setHost($host)
  {
    $this->host = $host;
  }
  
  public function getHost()
  {
    return $this->host;
  }
  
  public function setIsEnabled($isEnabled)
  {
    $this->isEnabled = $isEnabled;
  }
  
  public function getIsEnabled()
  {
    return $this->isEnabled;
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
  
  public function setSSLInfo(GoogleCloudApigeeV1TlsInfo $sSLInfo)
  {
    $this->sSLInfo = $sSLInfo;
  }
  
  public function getSSLInfo()
  {
    return $this->sSLInfo;
  }
}


class_alias(GoogleCloudApigeeV1TargetServer::class, 'Google_Service_Apigee_GoogleCloudApigeeV1TargetServer');
