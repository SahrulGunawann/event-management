<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1EvaluationSet extends \Google\Collection
{
  protected $collection_key = 'evaluationItems';
  
  public $createTime;
  
  public $displayName;
  
  public $evaluationItems;
  
  public $metadata;
  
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
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setEvaluationItems($evaluationItems)
  {
    $this->evaluationItems = $evaluationItems;
  }
  
  public function getEvaluationItems()
  {
    return $this->evaluationItems;
  }
  
  public function setMetadata($metadata)
  {
    $this->metadata = $metadata;
  }
  
  public function getMetadata()
  {
    return $this->metadata;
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


class_alias(GoogleCloudAiplatformV1EvaluationSet::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1EvaluationSet');
