<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2FileStoreDataProfile extends \Google\Collection
{
  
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
  
  public $dataStorageLocations;
  protected $domainsType = GooglePrivacyDlpV2Domain::class;
  protected $domainsDataType = 'array';
  protected $fileClusterSummariesType = GooglePrivacyDlpV2FileClusterSummary::class;
  protected $fileClusterSummariesDataType = 'array';
  protected $fileStoreInfoTypeSummariesType = GooglePrivacyDlpV2FileStoreInfoTypeSummary::class;
  protected $fileStoreInfoTypeSummariesDataType = 'array';
  
  public $fileStoreIsEmpty;
  
  public $fileStoreLocation;
  
  public $fileStorePath;
  
  public $fullResource;
  
  public $lastModifiedTime;
  
  public $locationType;
  
  public $name;
  
  public $profileLastGenerated;
  protected $profileStatusType = GooglePrivacyDlpV2ProfileStatus::class;
  protected $profileStatusDataType = '';
  
  public $projectDataProfile;
  
  public $projectId;
  protected $relatedResourcesType = GooglePrivacyDlpV2RelatedResource::class;
  protected $relatedResourcesDataType = 'array';
  protected $resourceAttributesType = GooglePrivacyDlpV2Value::class;
  protected $resourceAttributesDataType = 'map';
  
  public $resourceLabels;
  
  public $resourceVisibility;
  protected $sampleFindingsTableType = GooglePrivacyDlpV2BigQueryTable::class;
  protected $sampleFindingsTableDataType = '';
  protected $sensitivityScoreType = GooglePrivacyDlpV2SensitivityScore::class;
  protected $sensitivityScoreDataType = '';
  
  public $state;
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
  
  public function setDataStorageLocations($dataStorageLocations)
  {
    $this->dataStorageLocations = $dataStorageLocations;
  }
  
  public function getDataStorageLocations()
  {
    return $this->dataStorageLocations;
  }
  
  public function setDomains($domains)
  {
    $this->domains = $domains;
  }
  
  public function getDomains()
  {
    return $this->domains;
  }
  
  public function setFileClusterSummaries($fileClusterSummaries)
  {
    $this->fileClusterSummaries = $fileClusterSummaries;
  }
  
  public function getFileClusterSummaries()
  {
    return $this->fileClusterSummaries;
  }
  
  public function setFileStoreInfoTypeSummaries($fileStoreInfoTypeSummaries)
  {
    $this->fileStoreInfoTypeSummaries = $fileStoreInfoTypeSummaries;
  }
  
  public function getFileStoreInfoTypeSummaries()
  {
    return $this->fileStoreInfoTypeSummaries;
  }
  
  public function setFileStoreIsEmpty($fileStoreIsEmpty)
  {
    $this->fileStoreIsEmpty = $fileStoreIsEmpty;
  }
  
  public function getFileStoreIsEmpty()
  {
    return $this->fileStoreIsEmpty;
  }
  
  public function setFileStoreLocation($fileStoreLocation)
  {
    $this->fileStoreLocation = $fileStoreLocation;
  }
  
  public function getFileStoreLocation()
  {
    return $this->fileStoreLocation;
  }
  
  public function setFileStorePath($fileStorePath)
  {
    $this->fileStorePath = $fileStorePath;
  }
  
  public function getFileStorePath()
  {
    return $this->fileStorePath;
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
  
  public function setLocationType($locationType)
  {
    $this->locationType = $locationType;
  }
  
  public function getLocationType()
  {
    return $this->locationType;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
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
  
  public function setProjectId($projectId)
  {
    $this->projectId = $projectId;
  }
  
  public function getProjectId()
  {
    return $this->projectId;
  }
  
  public function setRelatedResources($relatedResources)
  {
    $this->relatedResources = $relatedResources;
  }
  
  public function getRelatedResources()
  {
    return $this->relatedResources;
  }
  
  public function setResourceAttributes($resourceAttributes)
  {
    $this->resourceAttributes = $resourceAttributes;
  }
  
  public function getResourceAttributes()
  {
    return $this->resourceAttributes;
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
  
  public function setSampleFindingsTable(GooglePrivacyDlpV2BigQueryTable $sampleFindingsTable)
  {
    $this->sampleFindingsTable = $sampleFindingsTable;
  }
  
  public function getSampleFindingsTable()
  {
    return $this->sampleFindingsTable;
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
  
  public function setTags($tags)
  {
    $this->tags = $tags;
  }
  
  public function getTags()
  {
    return $this->tags;
  }
}


class_alias(GooglePrivacyDlpV2FileStoreDataProfile::class, 'Google_Service_DLP_GooglePrivacyDlpV2FileStoreDataProfile');
