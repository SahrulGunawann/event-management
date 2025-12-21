<?php


namespace Google\Service\WorkloadManager;

class Evaluation extends \Google\Collection
{
  
  public const EVALUATION_TYPE_EVALUATION_TYPE_UNSPECIFIED = 'EVALUATION_TYPE_UNSPECIFIED';
  
  public const EVALUATION_TYPE_SAP = 'SAP';
  
  public const EVALUATION_TYPE_SQL_SERVER = 'SQL_SERVER';
  
  public const EVALUATION_TYPE_OTHER = 'OTHER';
  
  public const EVALUATION_TYPE_SCC_IAC = 'SCC_IAC';
  protected $collection_key = 'ruleVersions';
  protected $bigQueryDestinationType = BigQueryDestination::class;
  protected $bigQueryDestinationDataType = '';
  
  public $createTime;
  
  public $customRulesBucket;
  
  public $description;
  
  public $evaluationType;
  
  public $kmsKey;
  
  public $labels;
  
  public $name;
  protected $resourceFilterType = ResourceFilter::class;
  protected $resourceFilterDataType = '';
  protected $resourceStatusType = ResourceStatus::class;
  protected $resourceStatusDataType = '';
  
  public $ruleNames;
  
  public $ruleVersions;
  
  public $schedule;
  
  public $updateTime;

  
  public function setBigQueryDestination(BigQueryDestination $bigQueryDestination)
  {
    $this->bigQueryDestination = $bigQueryDestination;
  }
  
  public function getBigQueryDestination()
  {
    return $this->bigQueryDestination;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setCustomRulesBucket($customRulesBucket)
  {
    $this->customRulesBucket = $customRulesBucket;
  }
  
  public function getCustomRulesBucket()
  {
    return $this->customRulesBucket;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setEvaluationType($evaluationType)
  {
    $this->evaluationType = $evaluationType;
  }
  
  public function getEvaluationType()
  {
    return $this->evaluationType;
  }
  
  public function setKmsKey($kmsKey)
  {
    $this->kmsKey = $kmsKey;
  }
  
  public function getKmsKey()
  {
    return $this->kmsKey;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setResourceFilter(ResourceFilter $resourceFilter)
  {
    $this->resourceFilter = $resourceFilter;
  }
  
  public function getResourceFilter()
  {
    return $this->resourceFilter;
  }
  
  public function setResourceStatus(ResourceStatus $resourceStatus)
  {
    $this->resourceStatus = $resourceStatus;
  }
  
  public function getResourceStatus()
  {
    return $this->resourceStatus;
  }
  
  public function setRuleNames($ruleNames)
  {
    $this->ruleNames = $ruleNames;
  }
  
  public function getRuleNames()
  {
    return $this->ruleNames;
  }
  
  public function setRuleVersions($ruleVersions)
  {
    $this->ruleVersions = $ruleVersions;
  }
  
  public function getRuleVersions()
  {
    return $this->ruleVersions;
  }
  
  public function setSchedule($schedule)
  {
    $this->schedule = $schedule;
  }
  
  public function getSchedule()
  {
    return $this->schedule;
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


class_alias(Evaluation::class, 'Google_Service_WorkloadManager_Evaluation');
