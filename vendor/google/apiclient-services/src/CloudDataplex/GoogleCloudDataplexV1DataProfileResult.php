<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1DataProfileResult extends \Google\Model
{
  protected $catalogPublishingStatusType = GoogleCloudDataplexV1DataScanCatalogPublishingStatus::class;
  protected $catalogPublishingStatusDataType = '';
  protected $postScanActionsResultType = GoogleCloudDataplexV1DataProfileResultPostScanActionsResult::class;
  protected $postScanActionsResultDataType = '';
  protected $profileType = GoogleCloudDataplexV1DataProfileResultProfile::class;
  protected $profileDataType = '';
  
  public $rowCount;
  protected $scannedDataType = GoogleCloudDataplexV1ScannedData::class;
  protected $scannedDataDataType = '';

  
  public function setCatalogPublishingStatus(GoogleCloudDataplexV1DataScanCatalogPublishingStatus $catalogPublishingStatus)
  {
    $this->catalogPublishingStatus = $catalogPublishingStatus;
  }
  
  public function getCatalogPublishingStatus()
  {
    return $this->catalogPublishingStatus;
  }
  
  public function setPostScanActionsResult(GoogleCloudDataplexV1DataProfileResultPostScanActionsResult $postScanActionsResult)
  {
    $this->postScanActionsResult = $postScanActionsResult;
  }
  
  public function getPostScanActionsResult()
  {
    return $this->postScanActionsResult;
  }
  
  public function setProfile(GoogleCloudDataplexV1DataProfileResultProfile $profile)
  {
    $this->profile = $profile;
  }
  
  public function getProfile()
  {
    return $this->profile;
  }
  
  public function setRowCount($rowCount)
  {
    $this->rowCount = $rowCount;
  }
  
  public function getRowCount()
  {
    return $this->rowCount;
  }
  
  public function setScannedData(GoogleCloudDataplexV1ScannedData $scannedData)
  {
    $this->scannedData = $scannedData;
  }
  
  public function getScannedData()
  {
    return $this->scannedData;
  }
}


class_alias(GoogleCloudDataplexV1DataProfileResult::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1DataProfileResult');
