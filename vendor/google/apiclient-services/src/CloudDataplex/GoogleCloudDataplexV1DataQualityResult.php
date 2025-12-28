<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1DataQualityResult extends \Google\Collection
{
  protected $collection_key = 'rules';
  protected $anomalyDetectionGeneratedAssetsType = GoogleCloudDataplexV1DataQualityResultAnomalyDetectionGeneratedAssets::class;
  protected $anomalyDetectionGeneratedAssetsDataType = '';
  protected $catalogPublishingStatusType = GoogleCloudDataplexV1DataScanCatalogPublishingStatus::class;
  protected $catalogPublishingStatusDataType = '';
  protected $columnsType = GoogleCloudDataplexV1DataQualityColumnResult::class;
  protected $columnsDataType = 'array';
  protected $dimensionsType = GoogleCloudDataplexV1DataQualityDimensionResult::class;
  protected $dimensionsDataType = 'array';
  
  public $passed;
  protected $postScanActionsResultType = GoogleCloudDataplexV1DataQualityResultPostScanActionsResult::class;
  protected $postScanActionsResultDataType = '';
  
  public $rowCount;
  protected $rulesType = GoogleCloudDataplexV1DataQualityRuleResult::class;
  protected $rulesDataType = 'array';
  protected $scannedDataType = GoogleCloudDataplexV1ScannedData::class;
  protected $scannedDataDataType = '';
  
  public $score;

  
  public function setAnomalyDetectionGeneratedAssets(GoogleCloudDataplexV1DataQualityResultAnomalyDetectionGeneratedAssets $anomalyDetectionGeneratedAssets)
  {
    $this->anomalyDetectionGeneratedAssets = $anomalyDetectionGeneratedAssets;
  }
  
  public function getAnomalyDetectionGeneratedAssets()
  {
    return $this->anomalyDetectionGeneratedAssets;
  }
  
  public function setCatalogPublishingStatus(GoogleCloudDataplexV1DataScanCatalogPublishingStatus $catalogPublishingStatus)
  {
    $this->catalogPublishingStatus = $catalogPublishingStatus;
  }
  
  public function getCatalogPublishingStatus()
  {
    return $this->catalogPublishingStatus;
  }
  
  public function setColumns($columns)
  {
    $this->columns = $columns;
  }
  
  public function getColumns()
  {
    return $this->columns;
  }
  
  public function setDimensions($dimensions)
  {
    $this->dimensions = $dimensions;
  }
  
  public function getDimensions()
  {
    return $this->dimensions;
  }
  
  public function setPassed($passed)
  {
    $this->passed = $passed;
  }
  
  public function getPassed()
  {
    return $this->passed;
  }
  
  public function setPostScanActionsResult(GoogleCloudDataplexV1DataQualityResultPostScanActionsResult $postScanActionsResult)
  {
    $this->postScanActionsResult = $postScanActionsResult;
  }
  
  public function getPostScanActionsResult()
  {
    return $this->postScanActionsResult;
  }
  
  public function setRowCount($rowCount)
  {
    $this->rowCount = $rowCount;
  }
  
  public function getRowCount()
  {
    return $this->rowCount;
  }
  
  public function setRules($rules)
  {
    $this->rules = $rules;
  }
  
  public function getRules()
  {
    return $this->rules;
  }
  
  public function setScannedData(GoogleCloudDataplexV1ScannedData $scannedData)
  {
    $this->scannedData = $scannedData;
  }
  
  public function getScannedData()
  {
    return $this->scannedData;
  }
  
  public function setScore($score)
  {
    $this->score = $score;
  }
  
  public function getScore()
  {
    return $this->score;
  }
}


class_alias(GoogleCloudDataplexV1DataQualityResult::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1DataQualityResult');
