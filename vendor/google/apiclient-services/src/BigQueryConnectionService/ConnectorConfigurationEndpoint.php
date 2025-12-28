<?php


namespace Google\Service\BigQueryConnectionService;

class ConnectorConfigurationEndpoint extends \Google\Model
{
  
  public $hostPort;

  
  public function setHostPort($hostPort)
  {
    $this->hostPort = $hostPort;
  }
  
  public function getHostPort()
  {
    return $this->hostPort;
  }
}


class_alias(ConnectorConfigurationEndpoint::class, 'Google_Service_BigQueryConnectionService_ConnectorConfigurationEndpoint');
