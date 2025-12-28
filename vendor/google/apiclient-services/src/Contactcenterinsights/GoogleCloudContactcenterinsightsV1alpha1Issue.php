<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1alpha1Issue extends \Google\Collection
{
  protected $collection_key = 'sampleUtterances';
  
  public $createTime;
  
  public $displayDescription;
  
  public $displayName;
  
  public $name;
  
  public $sampleUtterances;
  
  public $updateTime;

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDisplayDescription($displayDescription)
  {
    $this->displayDescription = $displayDescription;
  }
  
  public function getDisplayDescription()
  {
    return $this->displayDescription;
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
  
  public function setSampleUtterances($sampleUtterances)
  {
    $this->sampleUtterances = $sampleUtterances;
  }
  
  public function getSampleUtterances()
  {
    return $this->sampleUtterances;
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


class_alias(GoogleCloudContactcenterinsightsV1alpha1Issue::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1alpha1Issue');
