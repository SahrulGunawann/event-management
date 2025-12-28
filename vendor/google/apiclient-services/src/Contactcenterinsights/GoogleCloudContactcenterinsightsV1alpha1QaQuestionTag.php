<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1alpha1QaQuestionTag extends \Google\Collection
{
  protected $collection_key = 'qaQuestionIds';
  
  public $createTime;
  
  public $displayName;
  
  public $name;
  
  public $qaQuestionIds;
  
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
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setQaQuestionIds($qaQuestionIds)
  {
    $this->qaQuestionIds = $qaQuestionIds;
  }
  
  public function getQaQuestionIds()
  {
    return $this->qaQuestionIds;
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


class_alias(GoogleCloudContactcenterinsightsV1alpha1QaQuestionTag::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1alpha1QaQuestionTag');
