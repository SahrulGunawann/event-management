<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2FileClusterSummary extends \Google\Collection
{
  protected $collection_key = 'fileStoreInfoTypeSummaries';
  protected $dataRiskLevelType = GooglePrivacyDlpV2DataRiskLevel::class;
  protected $dataRiskLevelDataType = '';
  protected $errorsType = GooglePrivacyDlpV2Error::class;
  protected $errorsDataType = 'array';
  protected $fileClusterTypeType = GooglePrivacyDlpV2FileClusterType::class;
  protected $fileClusterTypeDataType = '';
  protected $fileExtensionsScannedType = GooglePrivacyDlpV2FileExtensionInfo::class;
  protected $fileExtensionsScannedDataType = 'array';
  protected $fileExtensionsSeenType = GooglePrivacyDlpV2FileExtensionInfo::class;
  protected $fileExtensionsSeenDataType = 'array';
  protected $fileStoreInfoTypeSummariesType = GooglePrivacyDlpV2FileStoreInfoTypeSummary::class;
  protected $fileStoreInfoTypeSummariesDataType = 'array';
  
  public $noFilesExist;
  protected $sensitivityScoreType = GooglePrivacyDlpV2SensitivityScore::class;
  protected $sensitivityScoreDataType = '';

  
  public function setDataRiskLevel(GooglePrivacyDlpV2DataRiskLevel $dataRiskLevel)
  {
    $this->dataRiskLevel = $dataRiskLevel;
  }
  
  public function getDataRiskLevel()
  {
    return $this->dataRiskLevel;
  }
  
  public function setErrors($errors)
  {
    $this->errors = $errors;
  }
  
  public function getErrors()
  {
    return $this->errors;
  }
  
  public function setFileClusterType(GooglePrivacyDlpV2FileClusterType $fileClusterType)
  {
    $this->fileClusterType = $fileClusterType;
  }
  
  public function getFileClusterType()
  {
    return $this->fileClusterType;
  }
  
  public function setFileExtensionsScanned($fileExtensionsScanned)
  {
    $this->fileExtensionsScanned = $fileExtensionsScanned;
  }
  
  public function getFileExtensionsScanned()
  {
    return $this->fileExtensionsScanned;
  }
  
  public function setFileExtensionsSeen($fileExtensionsSeen)
  {
    $this->fileExtensionsSeen = $fileExtensionsSeen;
  }
  
  public function getFileExtensionsSeen()
  {
    return $this->fileExtensionsSeen;
  }
  
  public function setFileStoreInfoTypeSummaries($fileStoreInfoTypeSummaries)
  {
    $this->fileStoreInfoTypeSummaries = $fileStoreInfoTypeSummaries;
  }
  
  public function getFileStoreInfoTypeSummaries()
  {
    return $this->fileStoreInfoTypeSummaries;
  }
  
  public function setNoFilesExist($noFilesExist)
  {
    $this->noFilesExist = $noFilesExist;
  }
  
  public function getNoFilesExist()
  {
    return $this->noFilesExist;
  }
  
  public function setSensitivityScore(GooglePrivacyDlpV2SensitivityScore $sensitivityScore)
  {
    $this->sensitivityScore = $sensitivityScore;
  }
  
  public function getSensitivityScore()
  {
    return $this->sensitivityScore;
  }
}


class_alias(GooglePrivacyDlpV2FileClusterSummary::class, 'Google_Service_DLP_GooglePrivacyDlpV2FileClusterSummary');
