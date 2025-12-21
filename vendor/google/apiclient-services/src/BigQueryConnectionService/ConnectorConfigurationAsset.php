<?php


namespace Google\Service\BigQueryConnectionService;

class ConnectorConfigurationAsset extends \Google\Model
{
  
  public $database;
  
  public $googleCloudResource;

  
  public function setDatabase($database)
  {
    $this->database = $database;
  }
  
  public function getDatabase()
  {
    return $this->database;
  }
  
  public function setGoogleCloudResource($googleCloudResource)
  {
    $this->googleCloudResource = $googleCloudResource;
  }
  
  public function getGoogleCloudResource()
  {
    return $this->googleCloudResource;
  }
}


class_alias(ConnectorConfigurationAsset::class, 'Google_Service_BigQueryConnectionService_ConnectorConfigurationAsset');
