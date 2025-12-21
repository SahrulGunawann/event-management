<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1QaScorecard extends \Google\Model
{
  
  public const SOURCE_QA_SCORECARD_SOURCE_UNSPECIFIED = 'QA_SCORECARD_SOURCE_UNSPECIFIED';
  
  public const SOURCE_QA_SCORECARD_SOURCE_CUSTOMER_DEFINED = 'QA_SCORECARD_SOURCE_CUSTOMER_DEFINED';
  
  public const SOURCE_QA_SCORECARD_SOURCE_DISCOVERY_ENGINE = 'QA_SCORECARD_SOURCE_DISCOVERY_ENGINE';
  
  public $createTime;
  
  public $description;
  
  public $displayName;
  
  public $isDefault;
  
  public $name;
  
  public $source;
  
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
  
  public function setIsDefault($isDefault)
  {
    $this->isDefault = $isDefault;
  }
  
  public function getIsDefault()
  {
    return $this->isDefault;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setSource($source)
  {
    $this->source = $source;
  }
  
  public function getSource()
  {
    return $this->source;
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


class_alias(GoogleCloudContactcenterinsightsV1QaScorecard::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1QaScorecard');
