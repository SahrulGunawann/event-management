<?php


namespace Google\Service\CloudAlloyDBAdmin;

class ClientConnectionConfig extends \Google\Model
{
  
  public $requireConnectors;
  protected $sslConfigType = SslConfig::class;
  protected $sslConfigDataType = '';

  
  public function setRequireConnectors($requireConnectors)
  {
    $this->requireConnectors = $requireConnectors;
  }
  
  public function getRequireConnectors()
  {
    return $this->requireConnectors;
  }
  
  public function setSslConfig(SslConfig $sslConfig)
  {
    $this->sslConfig = $sslConfig;
  }
  
  public function getSslConfig()
  {
    return $this->sslConfig;
  }
}


class_alias(ClientConnectionConfig::class, 'Google_Service_CloudAlloyDBAdmin_ClientConnectionConfig');
