<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1Assessment extends \Google\Model
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_DRAFT = 'DRAFT';
  
  public const STATE_PUBLISHED = 'PUBLISHED';
  
  public const STATE_APPEALED = 'APPEALED';
  
  public const STATE_FINALIZED = 'FINALIZED';
  protected $agentInfoType = GoogleCloudContactcenterinsightsV1ConversationQualityMetadataAgentInfo::class;
  protected $agentInfoDataType = '';
  
  public $createTime;
  
  public $name;
  
  public $state;
  
  public $updateTime;

  
  public function setAgentInfo(GoogleCloudContactcenterinsightsV1ConversationQualityMetadataAgentInfo $agentInfo)
  {
    $this->agentInfo = $agentInfo;
  }
  
  public function getAgentInfo()
  {
    return $this->agentInfo;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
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
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
}


class_alias(GoogleCloudContactcenterinsightsV1Assessment::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1Assessment');
