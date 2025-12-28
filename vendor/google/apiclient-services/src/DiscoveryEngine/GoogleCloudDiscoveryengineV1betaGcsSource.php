<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1betaGcsSource extends \Google\Collection
{
  protected $collection_key = 'inputUris';
  
  public $dataSchema;
  
  public $inputUris;

  
  public function setDataSchema($dataSchema)
  {
    $this->dataSchema = $dataSchema;
  }
  
  public function getDataSchema()
  {
    return $this->dataSchema;
  }
  
  public function setInputUris($inputUris)
  {
    $this->inputUris = $inputUris;
  }
  
  public function getInputUris()
  {
    return $this->inputUris;
  }
}


class_alias(GoogleCloudDiscoveryengineV1betaGcsSource::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1betaGcsSource');
