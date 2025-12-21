<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2ProjectDataProfile extends \Google\Model
{
  protected $dataRiskLevelType = GooglePrivacyDlpV2DataRiskLevel::class;
  protected $dataRiskLevelDataType = '';
  
  public $fileStoreDataProfileCount;
  
  public $name;
  
  public $profileLastGenerated;
  protected $profileStatusType = GooglePrivacyDlpV2ProfileStatus::class;
  protected $profileStatusDataType = '';
  
  public $projectId;
  protected $sensitivityScoreType = GooglePrivacyDlpV2SensitivityScore::class;
  protected $sensitivityScoreDataType = '';
  
  public $tableDataProfileCount;

  
  public function setDataRiskLevel(GooglePrivacyDlpV2DataRiskLevel $dataRiskLevel)
  {
    $this->dataRiskLevel = $dataRiskLevel;
  }
  
  public function getDataRiskLevel()
  {
    return $this->dataRiskLevel;
  }
  
  public function setFileStoreDataProfileCount($fileStoreDataProfileCount)
  {
    $this->fileStoreDataProfileCount = $fileStoreDataProfileCount;
  }
  
  public function getFileStoreDataProfileCount()
  {
    return $this->fileStoreDataProfileCount;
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
  
  public function setProjectId($projectId)
  {
    $this->projectId = $projectId;
  }
  
  public function getProjectId()
  {
    return $this->projectId;
  }
  
  public function setSensitivityScore(GooglePrivacyDlpV2SensitivityScore $sensitivityScore)
  {
    $this->sensitivityScore = $sensitivityScore;
  }
  
  public function getSensitivityScore()
  {
    return $this->sensitivityScore;
  }
  
  public function setTableDataProfileCount($tableDataProfileCount)
  {
    $this->tableDataProfileCount = $tableDataProfileCount;
  }
  
  public function getTableDataProfileCount()
  {
    return $this->tableDataProfileCount;
  }
}


class_alias(GooglePrivacyDlpV2ProjectDataProfile::class, 'Google_Service_DLP_GooglePrivacyDlpV2ProjectDataProfile');
