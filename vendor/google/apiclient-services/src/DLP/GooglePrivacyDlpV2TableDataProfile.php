<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2TableDataProfile extends \Google\Collection
{
  
  public const ENCRYPTION_STATUS_ENCRYPTION_STATUS_UNSPECIFIED = 'ENCRYPTION_STATUS_UNSPECIFIED';
  
  public const ENCRYPTION_STATUS_ENCRYPTION_GOOGLE_MANAGED = 'ENCRYPTION_GOOGLE_MANAGED';
  
  public const ENCRYPTION_STATUS_ENCRYPTION_CUSTOMER_MANAGED = 'ENCRYPTION_CUSTOMER_MANAGED';
  
  public const RESOURCE_VISIBILITY_RESOURCE_VISIBILITY_UNSPECIFIED = 'RESOURCE_VISIBILITY_UNSPECIFIED';
  
  public const RESOURCE_VISIBILITY_RESOURCE_VISIBILITY_PUBLIC = 'RESOURCE_VISIBILITY_PUBLIC';
  
  public const RESOURCE_VISIBILITY_RESOURCE_VISIBILITY_INCONCLUSIVE = 'RESOURCE_VISIBILITY_INCONCLUSIVE';
  
  public const RESOURCE_VISIBILITY_RESOURCE_VISIBILITY_RESTRICTED = 'RESOURCE_VISIBILITY_RESTRICTED';
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_RUNNING = 'RUNNING';
  
  public const STATE_DONE = 'DONE';
  protected $collection_key = 'tags';
  protected $configSnapshotType = GooglePrivacyDlpV2DataProfileConfigSnapshot::class;
  protected $configSnapshotDataType = '';
  
  public $createTime;
  protected $dataRiskLevelType = GooglePrivacyDlpV2DataRiskLevel::class;
  protected $dataRiskLevelDataType = '';
  protected $dataSourceTypeType = GooglePrivacyDlpV2DataSourceType::class;
  protected $dataSourceTypeDataType = '';
  
  public $datasetId;
  
  public $datasetLocation;
  
  public $datasetProjectId;
  protected $domainsType = GooglePrivacyDlpV2Domain::class;
  protected $domainsDataType = 'array';
  
  public $encryptionStatus;
  
  public $expirationTime;
  
  public $failedColumnCount;
  
  public $fullResource;
  
  public $lastModifiedTime;
  
  public $name;
  protected $otherInfoTypesType = GooglePrivacyDlpV2OtherInfoTypeSummary::class;
  protected $otherInfoTypesDataType = 'array';
  protected $predictedInfoTypesType = GooglePrivacyDlpV2InfoTypeSummary::class;
  protected $predictedInfoTypesDataType = 'array';
  
  public $profileLastGenerated;
  protected $profileStatusType = GooglePrivacyDlpV2ProfileStatus::class;
  protected $profileStatusDataType = '';
  
  public $projectDataProfile;
  protected $relatedResourcesType = GooglePrivacyDlpV2RelatedResource::class;
  protected $relatedResourcesDataType = 'array';
  
  public $resourceLabels;
  
  public $resourceVisibility;
  
  public $rowCount;
  protected $sampleFindingsTableType = GooglePrivacyDlpV2BigQueryTable::class;
  protected $sampleFindingsTableDataType = '';
  
  public $scannedColumnCount;
  protected $sensitivityScoreType = GooglePrivacyDlpV2SensitivityScore::class;
  protected $sensitivityScoreDataType = '';
  
  public $state;
  
  public $tableId;
  
  public $tableSizeBytes;
  protected $tagsType = GooglePrivacyDlpV2Tag::class;
  protected $tagsDataType = 'array';

  
  public function setConfigSnapshot(GooglePrivacyDlpV2DataProfileConfigSnapshot $configSnapshot)
  {
    $this->configSnapshot = $configSnapshot;
  }
  
  public function getConfigSnapshot()
  {
    return $this->configSnapshot;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDataRiskLevel(GooglePrivacyDlpV2DataRiskLevel $dataRiskLevel)
  {
    $this->dataRiskLevel = $dataRiskLevel;
  }
  
  public function getDataRiskLevel()
  {
    return $this->dataRiskLevel;
  }
  
  public function setDataSourceType(GooglePrivacyDlpV2DataSourceType $dataSourceType)
  {
    $this->dataSourceType = $dataSourceType;
  }
  
  public function getDataSourceType()
  {
    return $this->dataSourceType;
  }
  
  public function setDatasetId($datasetId)
  {
    $this->datasetId = $datasetId;
  }
  
  public function getDatasetId()
  {
    return $this->datasetId;
  }
  
  public function setDatasetLocation($datasetLocation)
  {
    $this->datasetLocation = $datasetLocation;
  }
  
  public function getDatasetLocation()
  {
    return $this->datasetLocation;
  }
  
  public function setDatasetProjectId($datasetProjectId)
  {
    $this->datasetProjectId = $datasetProjectId;
  }
  
  public function getDatasetProjectId()
  {
    return $this->datasetProjectId;
  }
  
  public function setDomains($domains)
  {
    $this->domains = $domains;
  }
  
  public function getDomains()
  {
    return $this->domains;
  }
  
  public function setEncryptionStatus($encryptionStatus)
  {
    $this->encryptionStatus = $encryptionStatus;
  }
  
  public function getEncryptionStatus()
  {
    return $this->encryptionStatus;
  }
  
  public function setExpirationTime($expirationTime)
  {
    $this->expirationTime = $expirationTime;
  }
  
  public function getExpirationTime()
  {
    return $this->expirationTime;
  }
  
  public function setFailedColumnCount($failedColumnCount)
  {
    $this->failedColumnCount = $failedColumnCount;
  }
  
  public function getFailedColumnCount()
  {
    return $this->failedColumnCount;
  }
  
  public function setFullResource($fullResource)
  {
    $this->fullResource = $fullResource;
  }
  
  public function getFullResource()
  {
    return $this->fullResource;
  }
  
  public function setLastModifiedTime($lastModifiedTime)
  {
    $this->lastModifiedTime = $lastModifiedTime;
  }
  
  public function getLastModifiedTime()
  {
    return $this->lastModifiedTime;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setOtherInfoTypes($otherInfoTypes)
  {
    $this->otherInfoTypes = $otherInfoTypes;
  }
  
  public function getOtherInfoTypes()
  {
    return $this->otherInfoTypes;
  }
  
  public function setPredictedInfoTypes($predictedInfoTypes)
  {
    $this->predictedInfoTypes = $predictedInfoTypes;
  }
  
  public function getPredictedInfoTypes()
  {
    return $this->predictedInfoTypes;
  }
  
  public function setProfileLastGenerated($profileLastGenerated)
  {
    $this->profileLastGenerated = $profileLastGenerated;
  }
  
  public function getProfileLastGenerated()
  {
    return $this->profileLastGenerated;
  }
  
  public function setProfileStatus(GooglePrivacyDlpV2ProfileStatus $profileStatus)
  {
    $this->profileStatus = $profileStatus;
  }
  
  public function getProfileStatus()
  {
    return $this->profileStatus;
  }
  
  public function setProjectDataProfile($projectDataProfile)
  {
    $this->projectDataProfile = $projectDataProfile;
  }
  
  public function getProjectDataProfile()
  {
    return $this->projectDataProfile;
  }
  
  public function setRelatedResources($relatedResources)
  {
    $this->relatedResources = $relatedResources;
  }
  
  public function getRelatedResources()
  {
    return $this->relatedResources;
  }
  
  public function setResourceLabels($resourceLabels)
  {
    $this->resourceLabels = $resourceLabels;
  }
  
  public function getResourceLabels()
  {
    return $this->resourceLabels;
  }
  
  public function setResourceVisibility($resourceVisibility)
  {
    $this->resourceVisibility = $resourceVisibility;
  }
  
  public function getResourceVisibility()
  {
    return $this->resourceVisibility;
  }
  
  public function setRowCount($rowCount)
  {
    $this->rowCount = $rowCount;
  }
  
  public function getRowCount()
  {
    return $this->rowCount;
  }
  
  public function setSampleFindingsTable(GooglePrivacyDlpV2BigQueryTable $sampleFindingsTable)
  {
    $this->sampleFindingsTable = $sampleFindingsTable;
  }
  
  public function getSampleFindingsTable()
  {
    return $this->sampleFindingsTable;
  }
  
  public function setScannedColumnCount($scannedColumnCount)
  {
    $this->scannedColumnCount = $scannedColumnCount;
  }
  
  public function getScannedColumnCount()
  {
    return $this->scannedColumnCount;
  }
  
  public function setSensitivityScore(GooglePrivacyDlpV2SensitivityScore $sensitivityScore)
  {
    $this->sensitivityScore = $sensitivityScore;
  }
  
  public function getSensitivityScore()
  {
    return $this->sensitivityScore;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setTableId($tableId)
  {
    $this->tableId = $tableId;
  }
  
  public function getTableId()
  {
    return $this->tableId;
  }
  
  public function setTableSizeBytes($tableSizeBytes)
  {
    $this->tableSizeBytes = $tableSizeBytes;
  }
  
  public function getTableSizeBytes()
  {
    return $this->tableSizeBytes;
  }
  
  public function setTags($tags)
  {
    $this->tags = $tags;
  }
  
  public function getTags()
  {
    return $this->tags;
  }
}


class_alias(GooglePrivacyDlpV2TableDataProfile::class, 'Google_Service_DLP_GooglePrivacyDlpV2TableDataProfile');
