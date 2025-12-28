<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2ColumnDataProfile extends \Google\Collection
{
  
  public const COLUMN_TYPE_COLUMN_DATA_TYPE_UNSPECIFIED = 'COLUMN_DATA_TYPE_UNSPECIFIED';
  
  public const COLUMN_TYPE_TYPE_INT64 = 'TYPE_INT64';
  
  public const COLUMN_TYPE_TYPE_BOOL = 'TYPE_BOOL';
  
  public const COLUMN_TYPE_TYPE_FLOAT64 = 'TYPE_FLOAT64';
  
  public const COLUMN_TYPE_TYPE_STRING = 'TYPE_STRING';
  
  public const COLUMN_TYPE_TYPE_BYTES = 'TYPE_BYTES';
  
  public const COLUMN_TYPE_TYPE_TIMESTAMP = 'TYPE_TIMESTAMP';
  
  public const COLUMN_TYPE_TYPE_DATE = 'TYPE_DATE';
  
  public const COLUMN_TYPE_TYPE_TIME = 'TYPE_TIME';
  
  public const COLUMN_TYPE_TYPE_DATETIME = 'TYPE_DATETIME';
  
  public const COLUMN_TYPE_TYPE_GEOGRAPHY = 'TYPE_GEOGRAPHY';
  
  public const COLUMN_TYPE_TYPE_NUMERIC = 'TYPE_NUMERIC';
  
  public const COLUMN_TYPE_TYPE_RECORD = 'TYPE_RECORD';
  
  public const COLUMN_TYPE_TYPE_BIGNUMERIC = 'TYPE_BIGNUMERIC';
  
  public const COLUMN_TYPE_TYPE_JSON = 'TYPE_JSON';
  
  public const COLUMN_TYPE_TYPE_INTERVAL = 'TYPE_INTERVAL';
  
  public const COLUMN_TYPE_TYPE_RANGE_DATE = 'TYPE_RANGE_DATE';
  
  public const COLUMN_TYPE_TYPE_RANGE_DATETIME = 'TYPE_RANGE_DATETIME';
  
  public const COLUMN_TYPE_TYPE_RANGE_TIMESTAMP = 'TYPE_RANGE_TIMESTAMP';
  
  public const ESTIMATED_NULL_PERCENTAGE_NULL_PERCENTAGE_LEVEL_UNSPECIFIED = 'NULL_PERCENTAGE_LEVEL_UNSPECIFIED';
  
  public const ESTIMATED_NULL_PERCENTAGE_NULL_PERCENTAGE_VERY_LOW = 'NULL_PERCENTAGE_VERY_LOW';
  
  public const ESTIMATED_NULL_PERCENTAGE_NULL_PERCENTAGE_LOW = 'NULL_PERCENTAGE_LOW';
  
  public const ESTIMATED_NULL_PERCENTAGE_NULL_PERCENTAGE_MEDIUM = 'NULL_PERCENTAGE_MEDIUM';
  
  public const ESTIMATED_NULL_PERCENTAGE_NULL_PERCENTAGE_HIGH = 'NULL_PERCENTAGE_HIGH';
  
  public const ESTIMATED_UNIQUENESS_SCORE_UNIQUENESS_SCORE_LEVEL_UNSPECIFIED = 'UNIQUENESS_SCORE_LEVEL_UNSPECIFIED';
  
  public const ESTIMATED_UNIQUENESS_SCORE_UNIQUENESS_SCORE_LOW = 'UNIQUENESS_SCORE_LOW';
  
  public const ESTIMATED_UNIQUENESS_SCORE_UNIQUENESS_SCORE_MEDIUM = 'UNIQUENESS_SCORE_MEDIUM';
  
  public const ESTIMATED_UNIQUENESS_SCORE_UNIQUENESS_SCORE_HIGH = 'UNIQUENESS_SCORE_HIGH';
  
  public const POLICY_STATE_COLUMN_POLICY_STATE_UNSPECIFIED = 'COLUMN_POLICY_STATE_UNSPECIFIED';
  
  public const POLICY_STATE_COLUMN_POLICY_TAGGED = 'COLUMN_POLICY_TAGGED';
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_RUNNING = 'RUNNING';
  
  public const STATE_DONE = 'DONE';
  protected $collection_key = 'otherMatches';
  
  public $column;
  protected $columnInfoTypeType = GooglePrivacyDlpV2InfoTypeSummary::class;
  protected $columnInfoTypeDataType = '';
  
  public $columnType;
  protected $dataRiskLevelType = GooglePrivacyDlpV2DataRiskLevel::class;
  protected $dataRiskLevelDataType = '';
  
  public $datasetId;
  
  public $datasetLocation;
  
  public $datasetProjectId;
  
  public $estimatedNullPercentage;
  
  public $estimatedUniquenessScore;
  
  public $freeTextScore;
  
  public $name;
  protected $otherMatchesType = GooglePrivacyDlpV2OtherInfoTypeSummary::class;
  protected $otherMatchesDataType = 'array';
  
  public $policyState;
  
  public $profileLastGenerated;
  protected $profileStatusType = GooglePrivacyDlpV2ProfileStatus::class;
  protected $profileStatusDataType = '';
  protected $sensitivityScoreType = GooglePrivacyDlpV2SensitivityScore::class;
  protected $sensitivityScoreDataType = '';
  
  public $state;
  
  public $tableDataProfile;
  
  public $tableFullResource;
  
  public $tableId;

  
  public function setColumn($column)
  {
    $this->column = $column;
  }
  
  public function getColumn()
  {
    return $this->column;
  }
  
  public function setColumnInfoType(GooglePrivacyDlpV2InfoTypeSummary $columnInfoType)
  {
    $this->columnInfoType = $columnInfoType;
  }
  
  public function getColumnInfoType()
  {
    return $this->columnInfoType;
  }
  
  public function setColumnType($columnType)
  {
    $this->columnType = $columnType;
  }
  
  public function getColumnType()
  {
    return $this->columnType;
  }
  
  public function setDataRiskLevel(GooglePrivacyDlpV2DataRiskLevel $dataRiskLevel)
  {
    $this->dataRiskLevel = $dataRiskLevel;
  }
  
  public function getDataRiskLevel()
  {
    return $this->dataRiskLevel;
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
  
  public function setEstimatedNullPercentage($estimatedNullPercentage)
  {
    $this->estimatedNullPercentage = $estimatedNullPercentage;
  }
  
  public function getEstimatedNullPercentage()
  {
    return $this->estimatedNullPercentage;
  }
  
  public function setEstimatedUniquenessScore($estimatedUniquenessScore)
  {
    $this->estimatedUniquenessScore = $estimatedUniquenessScore;
  }
  
  public function getEstimatedUniquenessScore()
  {
    return $this->estimatedUniquenessScore;
  }
  public function setFreeTextScore($freeTextScore)
  {
    $this->freeTextScore = $freeTextScore;
  }
  public function getFreeTextScore()
  {
    return $this->freeTextScore;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setOtherMatches($otherMatches)
  {
    $this->otherMatches = $otherMatches;
  }
  
  public function getOtherMatches()
  {
    return $this->otherMatches;
  }
  
  public function setPolicyState($policyState)
  {
    $this->policyState = $policyState;
  }
  
  public function getPolicyState()
  {
    return $this->policyState;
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
  
  public function setTableDataProfile($tableDataProfile)
  {
    $this->tableDataProfile = $tableDataProfile;
  }
  
  public function getTableDataProfile()
  {
    return $this->tableDataProfile;
  }
  
  public function setTableFullResource($tableFullResource)
  {
    $this->tableFullResource = $tableFullResource;
  }
  
  public function getTableFullResource()
  {
    return $this->tableFullResource;
  }
  
  public function setTableId($tableId)
  {
    $this->tableId = $tableId;
  }
  
  public function getTableId()
  {
    return $this->tableId;
  }
}


class_alias(GooglePrivacyDlpV2ColumnDataProfile::class, 'Google_Service_DLP_GooglePrivacyDlpV2ColumnDataProfile');
