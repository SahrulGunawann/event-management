<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1SecurityProfile extends \Google\Collection
{
  protected $collection_key = 'scoringConfigs';
  
  public $description;
  
  public $displayName;
  protected $environmentsType = GoogleCloudApigeeV1SecurityProfileEnvironment::class;
  protected $environmentsDataType = 'array';
  
  public $maxScore;
  
  public $minScore;
  
  public $name;
  protected $profileConfigType = GoogleCloudApigeeV1ProfileConfig::class;
  protected $profileConfigDataType = '';
  
  public $revisionCreateTime;
  
  public $revisionId;
  
  public $revisionPublishTime;
  
  public $revisionUpdateTime;
  protected $scoringConfigsType = GoogleCloudApigeeV1SecurityProfileScoringConfig::class;
  protected $scoringConfigsDataType = 'array';

  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setEnvironments($environments)
  {
    $this->environments = $environments;
  }
  
  public function getEnvironments()
  {
    return $this->environments;
  }
  
  public function setMaxScore($maxScore)
  {
    $this->maxScore = $maxScore;
  }
  
  public function getMaxScore()
  {
    return $this->maxScore;
  }
  
  public function setMinScore($minScore)
  {
    $this->minScore = $minScore;
  }
  
  public function getMinScore()
  {
    return $this->minScore;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setProfileConfig(GoogleCloudApigeeV1ProfileConfig $profileConfig)
  {
    $this->profileConfig = $profileConfig;
  }
  
  public function getProfileConfig()
  {
    return $this->profileConfig;
  }
  
  public function setRevisionCreateTime($revisionCreateTime)
  {
    $this->revisionCreateTime = $revisionCreateTime;
  }
  
  public function getRevisionCreateTime()
  {
    return $this->revisionCreateTime;
  }
  
  public function setRevisionId($revisionId)
  {
    $this->revisionId = $revisionId;
  }
  
  public function getRevisionId()
  {
    return $this->revisionId;
  }
  
  public function setRevisionPublishTime($revisionPublishTime)
  {
    $this->revisionPublishTime = $revisionPublishTime;
  }
  
  public function getRevisionPublishTime()
  {
    return $this->revisionPublishTime;
  }
  
  public function setRevisionUpdateTime($revisionUpdateTime)
  {
    $this->revisionUpdateTime = $revisionUpdateTime;
  }
  
  public function getRevisionUpdateTime()
  {
    return $this->revisionUpdateTime;
  }
  
  public function setScoringConfigs($scoringConfigs)
  {
    $this->scoringConfigs = $scoringConfigs;
  }
  
  public function getScoringConfigs()
  {
    return $this->scoringConfigs;
  }
}


class_alias(GoogleCloudApigeeV1SecurityProfile::class, 'Google_Service_Apigee_GoogleCloudApigeeV1SecurityProfile');
