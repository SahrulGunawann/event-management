<?php


namespace Google\Service\CloudRetail;

class GoogleCloudRetailV2GcsSource extends \Google\Collection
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


class_alias(GoogleCloudRetailV2GcsSource::class, 'Google_Service_CloudRetail_GoogleCloudRetailV2GcsSource');
