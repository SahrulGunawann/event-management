<?php


namespace Google\Service\MigrationCenterAPI;

class ReportConfig extends \Google\Collection
{
  protected $collection_key = 'groupPreferencesetAssignments';
  
  public $createTime;
  
  public $description;
  
  public $displayName;
  protected $groupPreferencesetAssignmentsType = ReportConfigGroupPreferenceSetAssignment::class;
  protected $groupPreferencesetAssignmentsDataType = 'array';
  
  public $name;
  
  public $updateTime;

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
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
  
  public function setGroupPreferencesetAssignments($groupPreferencesetAssignments)
  {
    $this->groupPreferencesetAssignments = $groupPreferencesetAssignments;
  }
  
  public function getGroupPreferencesetAssignments()
  {
    return $this->groupPreferencesetAssignments;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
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


class_alias(ReportConfig::class, 'Google_Service_MigrationCenterAPI_ReportConfig');
