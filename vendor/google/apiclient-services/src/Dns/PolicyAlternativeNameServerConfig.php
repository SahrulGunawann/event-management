<?php


namespace Google\Service\Dns;

class PolicyAlternativeNameServerConfig extends \Google\Collection
{
  protected $collection_key = 'targetNameServers';
  
  public $kind;
  protected $targetNameServersType = PolicyAlternativeNameServerConfigTargetNameServer::class;
  protected $targetNameServersDataType = 'array';

  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setTargetNameServers($targetNameServers)
  {
    $this->targetNameServers = $targetNameServers;
  }
  
  public function getTargetNameServers()
  {
    return $this->targetNameServers;
  }
}


class_alias(PolicyAlternativeNameServerConfig::class, 'Google_Service_Dns_PolicyAlternativeNameServerConfig');
