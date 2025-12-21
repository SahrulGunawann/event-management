<?php


namespace Google\Service\Datastream;

class SingleTargetDataset extends \Google\Model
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


class_alias(SingleTargetDataset::class, 'Google_Service_Datastream_SingleTargetDataset');
