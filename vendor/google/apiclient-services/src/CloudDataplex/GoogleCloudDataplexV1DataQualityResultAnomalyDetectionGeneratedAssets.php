<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1DataQualityResultAnomalyDetectionGeneratedAssets extends \Google\Model
{
  
  public $dataIntermediateTable;
  
  public $freshnessIntermediateTable;
  
  public $resultTable;
  
  public $volumeIntermediateTable;

  
  public function setDataIntermediateTable($dataIntermediateTable)
  {
    $this->dataIntermediateTable = $dataIntermediateTable;
  }
  
  public function getDataIntermediateTable()
  {
    return $this->dataIntermediateTable;
  }
  
  public function setFreshnessIntermediateTable($freshnessIntermediateTable)
  {
    $this->freshnessIntermediateTable = $freshnessIntermediateTable;
  }
  
  public function getFreshnessIntermediateTable()
  {
    return $this->freshnessIntermediateTable;
  }
  
  public function setResultTable($resultTable)
  {
    $this->resultTable = $resultTable;
  }
  
  public function getResultTable()
  {
    return $this->resultTable;
  }
  
  public function setVolumeIntermediateTable($volumeIntermediateTable)
  {
    $this->volumeIntermediateTable = $volumeIntermediateTable;
  }
  
  public function getVolumeIntermediateTable()
  {
    return $this->volumeIntermediateTable;
  }
}


class_alias(GoogleCloudDataplexV1DataQualityResultAnomalyDetectionGeneratedAssets::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1DataQualityResultAnomalyDetectionGeneratedAssets');
