<?php


namespace Google\Service\BigQueryConnectionService;

class ConnectorConfiguration extends \Google\Model
{
  protected $assetType = ConnectorConfigurationAsset::class;
  protected $assetDataType = '';
  protected $authenticationType = ConnectorConfigurationAuthentication::class;
  protected $authenticationDataType = '';
  
  public $connectorId;
  protected $endpointType = ConnectorConfigurationEndpoint::class;
  protected $endpointDataType = '';
  protected $networkType = ConnectorConfigurationNetwork::class;
  protected $networkDataType = '';

  
  public function setAsset(ConnectorConfigurationAsset $asset)
  {
    $this->asset = $asset;
  }
  
  public function getAsset()
  {
    return $this->asset;
  }
  
  public function setAuthentication(ConnectorConfigurationAuthentication $authentication)
  {
    $this->authentication = $authentication;
  }
  
  public function getAuthentication()
  {
    return $this->authentication;
  }
  
  public function setConnectorId($connectorId)
  {
    $this->connectorId = $connectorId;
  }
  
  public function getConnectorId()
  {
    return $this->connectorId;
  }
  
  public function setEndpoint(ConnectorConfigurationEndpoint $endpoint)
  {
    $this->endpoint = $endpoint;
  }
  
  public function getEndpoint()
  {
    return $this->endpoint;
  }
  
  public function setNetwork(ConnectorConfigurationNetwork $network)
  {
    $this->network = $network;
  }
  
  public function getNetwork()
  {
    return $this->network;
  }
}


class_alias(ConnectorConfiguration::class, 'Google_Service_BigQueryConnectionService_ConnectorConfiguration');
