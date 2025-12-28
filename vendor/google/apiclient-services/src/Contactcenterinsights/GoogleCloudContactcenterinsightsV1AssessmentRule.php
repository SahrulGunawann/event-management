<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1AssessmentRule extends \Google\Model
{
  
  public $active;
  
  public $createTime;
  
  public $displayName;
  
  public $name;
  protected $sampleRuleType = GoogleCloudContactcenterinsightsV1SampleRule::class;
  protected $sampleRuleDataType = '';
  protected $scheduleInfoType = GoogleCloudContactcenterinsightsV1ScheduleInfo::class;
  protected $scheduleInfoDataType = '';
  
  public $updateTime;

  
  public function setActive($active)
  {
    $this->active = $active;
  }
  
  public function getActive()
  {
    return $this->active;
  }
  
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
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setSampleRule(GoogleCloudContactcenterinsightsV1SampleRule $sampleRule)
  {
    $this->sampleRule = $sampleRule;
  }
  
  public function getSampleRule()
  {
    return $this->sampleRule;
  }
  
  public function setScheduleInfo(GoogleCloudContactcenterinsightsV1ScheduleInfo $scheduleInfo)
  {
    $this->scheduleInfo = $scheduleInfo;
  }
  
  public function getScheduleInfo()
  {
    return $this->scheduleInfo;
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


class_alias(GoogleCloudContactcenterinsightsV1AssessmentRule::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1AssessmentRule');
