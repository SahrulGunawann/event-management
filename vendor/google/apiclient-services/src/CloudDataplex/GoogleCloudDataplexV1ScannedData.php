<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1ScannedData extends \Google\Model
{
  protected $incrementalFieldType = GoogleCloudDataplexV1ScannedDataIncrementalField::class;
  protected $incrementalFieldDataType = '';

  
  public function setIncrementalField(GoogleCloudDataplexV1ScannedDataIncrementalField $incrementalField)
  {
    $this->incrementalField = $incrementalField;
  }
  
  public function getIncrementalField()
  {
    return $this->incrementalField;
  }
}


class_alias(GoogleCloudDataplexV1ScannedData::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1ScannedData');
