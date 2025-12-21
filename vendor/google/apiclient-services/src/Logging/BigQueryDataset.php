<?php


namespace Google\Service\Logging;

class BigQueryDataset extends \Google\Model
{
  
  public $datasetId;

  
  public function setDatasetId($datasetId)
  {
    $this->datasetId = $datasetId;
  }
  
  public function getDatasetId()
  {
    return $this->datasetId;
  }
}


class_alias(BigQueryDataset::class, 'Google_Service_Logging_BigQueryDataset');
