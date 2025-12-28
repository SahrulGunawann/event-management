<?php


namespace Google\Service\BigQueryConnectionService;

class ConnectorConfigurationNetwork extends \Google\Model
{
  protected $privateServiceConnectType = ConnectorConfigurationPrivateServiceConnect::class;
  protected $privateServiceConnectDataType = '';

  
  public function setPrivateServiceConnect(ConnectorConfigurationPrivateServiceConnect $privateServiceConnect)
  {
    $this->privateServiceConnect = $privateServiceConnect;
  }
  
  public function getPrivateServiceConnect()
  {
    return $this->privateServiceConnect;
  }
}


class_alias(ConnectorConfigurationNetwork::class, 'Google_Service_BigQueryConnectionService_ConnectorConfigurationNetwork');
