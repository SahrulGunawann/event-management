<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1ListEncryptionConfigsResponse extends \Google\Collection
{
  protected $collection_key = 'unreachableLocations';
  protected $encryptionConfigsType = GoogleCloudDataplexV1EncryptionConfig::class;
  protected $encryptionConfigsDataType = 'array';
  
  public $nextPageToken;
  
  public $unreachableLocations;

  
  public function setEncryptionConfigs($encryptionConfigs)
  {
    $this->encryptionConfigs = $encryptionConfigs;
  }
  
  public function getEncryptionConfigs()
  {
    return $this->encryptionConfigs;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setUnreachableLocations($unreachableLocations)
  {
    $this->unreachableLocations = $unreachableLocations;
  }
  
  public function getUnreachableLocations()
  {
    return $this->unreachableLocations;
  }
}


class_alias(GoogleCloudDataplexV1ListEncryptionConfigsResponse::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1ListEncryptionConfigsResponse');
