<?php


namespace Google\Service\Datastream;

class DatasetTemplate extends \Google\Model
{
  
  public $datasetIdPrefix;
  
  public $kmsKeyName;
  
  public $location;

  
  public function setDatasetIdPrefix($datasetIdPrefix)
  {
    $this->datasetIdPrefix = $datasetIdPrefix;
  }
  
  public function getDatasetIdPrefix()
  {
    return $this->datasetIdPrefix;
  }
  
  public function setKmsKeyName($kmsKeyName)
  {
    $this->kmsKeyName = $kmsKeyName;
  }
  
  public function getKmsKeyName()
  {
    return $this->kmsKeyName;
  }
  
  public function setLocation($location)
  {
    $this->location = $location;
  }
  
  public function getLocation()
  {
    return $this->location;
  }
}


class_alias(DatasetTemplate::class, 'Google_Service_Datastream_DatasetTemplate');
