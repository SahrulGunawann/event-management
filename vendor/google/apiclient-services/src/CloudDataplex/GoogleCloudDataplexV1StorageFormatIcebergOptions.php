<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1StorageFormatIcebergOptions extends \Google\Model
{
  
  public $metadataLocation;

  
  public function setMetadataLocation($metadataLocation)
  {
    $this->metadataLocation = $metadataLocation;
  }
  
  public function getMetadataLocation()
  {
    return $this->metadataLocation;
  }
}


class_alias(GoogleCloudDataplexV1StorageFormatIcebergOptions::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1StorageFormatIcebergOptions');
