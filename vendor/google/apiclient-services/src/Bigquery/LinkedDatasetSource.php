<?php


namespace Google\Service\Bigquery;

class LinkedDatasetSource extends \Google\Model
{
  protected $sourceDatasetType = DatasetReference::class;
  protected $sourceDatasetDataType = '';

  
  public function setSourceDataset(DatasetReference $sourceDataset)
  {
    $this->sourceDataset = $sourceDataset;
  }
  
  public function getSourceDataset()
  {
    return $this->sourceDataset;
  }
}


class_alias(LinkedDatasetSource::class, 'Google_Service_Bigquery_LinkedDatasetSource');
