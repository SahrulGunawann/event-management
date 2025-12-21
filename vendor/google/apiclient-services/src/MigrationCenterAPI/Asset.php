<?php


namespace Google\Service\MigrationCenterAPI;

class Asset extends \Google\Collection
{
  protected $collection_key = 'sources';
  
  public $assignedGroups;
  
  public $attributes;
  
  public $createTime;
  protected $databaseDeploymentDetailsType = DatabaseDeploymentDetails::class;
  protected $databaseDeploymentDetailsDataType = '';
  protected $databaseDetailsType = DatabaseDetails::class;
  protected $databaseDetailsDataType = '';
  
  public $hidden;
  
  public $hideReason;
  
  public $hideTime;
  protected $insightListType = InsightList::class;
  protected $insightListDataType = '';
  
  public $labels;
  protected $machineDetailsType = MachineDetails::class;
  protected $machineDetailsDataType = '';
  
  public $name;
  protected $performanceDataType = AssetPerformanceData::class;
  protected $performanceDataDataType = '';
  
  public $sources;
  
  public $title;
  
  public $updateTime;

  
  public function setAssignedGroups($assignedGroups)
  {
    $this->assignedGroups = $assignedGroups;
  }
  
  public function getAssignedGroups()
  {
    return $this->assignedGroups;
  }
  
  public function setAttributes($attributes)
  {
    $this->attributes = $attributes;
  }
  
  public function getAttributes()
  {
    return $this->attributes;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDatabaseDeploymentDetails(DatabaseDeploymentDetails $databaseDeploymentDetails)
  {
    $this->databaseDeploymentDetails = $databaseDeploymentDetails;
  }
  
  public function getDatabaseDeploymentDetails()
  {
    return $this->databaseDeploymentDetails;
  }
  
  public function setDatabaseDetails(DatabaseDetails $databaseDetails)
  {
    $this->databaseDetails = $databaseDetails;
  }
  
  public function getDatabaseDetails()
  {
    return $this->databaseDetails;
  }
  
  public function setHidden($hidden)
  {
    $this->hidden = $hidden;
  }
  
  public function getHidden()
  {
    return $this->hidden;
  }
  
  public function setHideReason($hideReason)
  {
    $this->hideReason = $hideReason;
  }
  
  public function getHideReason()
  {
    return $this->hideReason;
  }
  
  public function setHideTime($hideTime)
  {
    $this->hideTime = $hideTime;
  }
  
  public function getHideTime()
  {
    return $this->hideTime;
  }
  
  public function setInsightList(InsightList $insightList)
  {
    $this->insightList = $insightList;
  }
  
  public function getInsightList()
  {
    return $this->insightList;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setMachineDetails(MachineDetails $machineDetails)
  {
    $this->machineDetails = $machineDetails;
  }
  
  public function getMachineDetails()
  {
    return $this->machineDetails;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPerformanceData(AssetPerformanceData $performanceData)
  {
    $this->performanceData = $performanceData;
  }
  
  public function getPerformanceData()
  {
    return $this->performanceData;
  }
  
  public function setSources($sources)
  {
    $this->sources = $sources;
  }
  
  public function getSources()
  {
    return $this->sources;
  }
  
  public function setTitle($title)
  {
    $this->title = $title;
  }
  
  public function getTitle()
  {
    return $this->title;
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


class_alias(Asset::class, 'Google_Service_MigrationCenterAPI_Asset');
