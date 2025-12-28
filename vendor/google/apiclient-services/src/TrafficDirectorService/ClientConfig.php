<?php


namespace Google\Service\TrafficDirectorService;

class ClientConfig extends \Google\Collection
{
  protected $collection_key = 'xdsConfig';
  
  public $clientScope;
  protected $genericXdsConfigsType = GenericXdsConfig::class;
  protected $genericXdsConfigsDataType = 'array';
  protected $nodeType = Node::class;
  protected $nodeDataType = '';
  protected $xdsConfigType = PerXdsConfig::class;
  protected $xdsConfigDataType = 'array';

  
  public function setClientScope($clientScope)
  {
    $this->clientScope = $clientScope;
  }
  
  public function getClientScope()
  {
    return $this->clientScope;
  }
  
  public function setGenericXdsConfigs($genericXdsConfigs)
  {
    $this->genericXdsConfigs = $genericXdsConfigs;
  }
  
  public function getGenericXdsConfigs()
  {
    return $this->genericXdsConfigs;
  }
  
  public function setNode(Node $node)
  {
    $this->node = $node;
  }
  
  public function getNode()
  {
    return $this->node;
  }
  
  public function setXdsConfig($xdsConfig)
  {
    $this->xdsConfig = $xdsConfig;
  }
  
  public function getXdsConfig()
  {
    return $this->xdsConfig;
  }
}


class_alias(ClientConfig::class, 'Google_Service_TrafficDirectorService_ClientConfig');
