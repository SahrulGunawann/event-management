<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1alpha1IssueModel extends \Google\Model
{
  
  public const MODEL_TYPE_MODEL_TYPE_UNSPECIFIED = 'MODEL_TYPE_UNSPECIFIED';
  
  public const MODEL_TYPE_TYPE_V1 = 'TYPE_V1';
  
  public const MODEL_TYPE_TYPE_V2 = 'TYPE_V2';
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_UNDEPLOYED = 'UNDEPLOYED';
  
  public const STATE_DEPLOYING = 'DEPLOYING';
  
  public const STATE_DEPLOYED = 'DEPLOYED';
  
  public const STATE_UNDEPLOYING = 'UNDEPLOYING';
  
  public const STATE_DELETING = 'DELETING';
  
  public $createTime;
  
  public $displayName;
  protected $inputDataConfigType = GoogleCloudContactcenterinsightsV1alpha1IssueModelInputDataConfig::class;
  protected $inputDataConfigDataType = '';
  
  public $issueCount;
  
  public $languageCode;
  
  public $modelType;
  
  public $name;
  
  public $state;
  protected $trainingStatsType = GoogleCloudContactcenterinsightsV1alpha1IssueModelLabelStats::class;
  protected $trainingStatsDataType = '';
  
  public $updateTime;

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setInputDataConfig(GoogleCloudContactcenterinsightsV1alpha1IssueModelInputDataConfig $inputDataConfig)
  {
    $this->inputDataConfig = $inputDataConfig;
  }
  
  public function getInputDataConfig()
  {
    return $this->inputDataConfig;
  }
  
  public function setIssueCount($issueCount)
  {
    $this->issueCount = $issueCount;
  }
  
  public function getIssueCount()
  {
    return $this->issueCount;
  }
  
  public function setLanguageCode($languageCode)
  {
    $this->languageCode = $languageCode;
  }
  
  public function getLanguageCode()
  {
    return $this->languageCode;
  }
  
  public function setModelType($modelType)
  {
    $this->modelType = $modelType;
  }
  
  public function getModelType()
  {
    return $this->modelType;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setTrainingStats(GoogleCloudContactcenterinsightsV1alpha1IssueModelLabelStats $trainingStats)
  {
    $this->trainingStats = $trainingStats;
  }
  
  public function getTrainingStats()
  {
    return $this->trainingStats;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
}


class_alias(GoogleCloudContactcenterinsightsV1alpha1IssueModel::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1alpha1IssueModel');
