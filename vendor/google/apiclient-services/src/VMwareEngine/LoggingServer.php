<?php


namespace Google\Service\VMwareEngine;

class LoggingServer extends \Google\Model
{
  
  public const PROTOCOL_PROTOCOL_UNSPECIFIED = 'PROTOCOL_UNSPECIFIED';
  
  public const PROTOCOL_UDP = 'UDP';
  
  public const PROTOCOL_TCP = 'TCP';
  
  public const PROTOCOL_TLS = 'TLS';
  
  public const PROTOCOL_SSL = 'SSL';
  
  public const PROTOCOL_RELP = 'RELP';
  
  public const SOURCE_TYPE_SOURCE_TYPE_UNSPECIFIED = 'SOURCE_TYPE_UNSPECIFIED';
  
  public const SOURCE_TYPE_ESXI = 'ESXI';
  
  public const SOURCE_TYPE_VCSA = 'VCSA';
  
  public $createTime;
  
  public $hostname;
  
  public $name;
  
  public $port;
  
  public $protocol;
  
  public $sourceType;
  
  public $uid;
  
  public $updateTime;

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setHostname($hostname)
  {
    $this->hostname = $hostname;
  }
  
  public function getHostname()
  {
    return $this->hostname;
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
  
  public function setSourceType($sourceType)
  {
    $this->sourceType = $sourceType;
  }
  
  public function getSourceType()
  {
    return $this->sourceType;
  }
  
  public function setUid($uid)
  {
    $this->uid = $uid;
  }
  
  public function getUid()
  {
    return $this->uid;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
}


class_alias(LoggingServer::class, 'Google_Service_VMwareEngine_LoggingServer');
