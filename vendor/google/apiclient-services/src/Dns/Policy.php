<?php


namespace Google\Service\Dns;

class Policy extends \Google\Collection
{
  protected $collection_key = 'networks';
  protected $alternativeNameServerConfigType = PolicyAlternativeNameServerConfig::class;
  protected $alternativeNameServerConfigDataType = '';
  
  public $description;
  protected $dns64ConfigType = PolicyDns64Config::class;
  protected $dns64ConfigDataType = '';
  
  public $enableInboundForwarding;
  
  public $enableLogging;
  
  public $id;
  
  public $kind;
  
  public $name;
  protected $networksType = PolicyNetwork::class;
  protected $networksDataType = 'array';

  
  public function setAlternativeNameServerConfig(PolicyAlternativeNameServerConfig $alternativeNameServerConfig)
  {
    $this->alternativeNameServerConfig = $alternativeNameServerConfig;
  }
  
  public function getAlternativeNameServerConfig()
  {
    return $this->alternativeNameServerConfig;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setDns64Config(PolicyDns64Config $dns64Config)
  {
    $this->dns64Config = $dns64Config;
  }
  
  public function getDns64Config()
  {
    return $this->dns64Config;
  }
  
  public function setEnableInboundForwarding($enableInboundForwarding)
  {
    $this->enableInboundForwarding = $enableInboundForwarding;
  }
  
  public function getEnableInboundForwarding()
  {
    return $this->enableInboundForwarding;
  }
  
  public function setEnableLogging($enableLogging)
  {
    $this->enableLogging = $enableLogging;
  }
  
  public function getEnableLogging()
  {
    return $this->enableLogging;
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
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setNetworks($networks)
  {
    $this->networks = $networks;
  }
  
  public function getNetworks()
  {
    return $this->networks;
  }
}


class_alias(Policy::class, 'Google_Service_Dns_Policy');
