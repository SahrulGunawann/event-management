<?php


namespace Google\Service\Container;

class BigQueryDestination extends \Google\Model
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


class_alias(BigQueryDestination::class, 'Google_Service_Container_BigQueryDestination');
