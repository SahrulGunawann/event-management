<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2BigQueryRegex extends \Google\Model
{
  
  public $datasetIdRegex;
  
  public $projectIdRegex;
  
  public $tableIdRegex;

  
  public function setDatasetIdRegex($datasetIdRegex)
  {
    $this->datasetIdRegex = $datasetIdRegex;
  }
  
  public function getDatasetIdRegex()
  {
    return $this->datasetIdRegex;
  }
  
  public function setProjectIdRegex($projectIdRegex)
  {
    $this->projectIdRegex = $projectIdRegex;
  }
  
  public function getProjectIdRegex()
  {
    return $this->projectIdRegex;
  }
  
  public function setTableIdRegex($tableIdRegex)
  {
    $this->tableIdRegex = $tableIdRegex;
  }
  
  public function getTableIdRegex()
  {
    return $this->tableIdRegex;
  }
}


class_alias(GooglePrivacyDlpV2BigQueryRegex::class, 'Google_Service_DLP_GooglePrivacyDlpV2BigQueryRegex');
