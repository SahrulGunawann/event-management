<?php


namespace Google\Service\Bigquery;

class DatasetAccessEntry extends \Google\Collection
{
  protected $collection_key = 'targetTypes';
  protected $datasetType = DatasetReference::class;
  protected $datasetDataType = '';
  
  public $targetTypes;

  
  public function setDataset(DatasetReference $dataset)
  {
    $this->dataset = $dataset;
  }
  
  public function getDataset()
  {
    return $this->dataset;
  }
  
  public function setTargetTypes($targetTypes)
  {
    $this->targetTypes = $targetTypes;
  }
  
  public function getTargetTypes()
  {
    return $this->targetTypes;
  }
}


class_alias(DatasetAccessEntry::class, 'Google_Service_Bigquery_DatasetAccessEntry');
