<?php


namespace Google\Service\RecommendationsAI;

class GoogleCloudRecommendationengineV1beta1PurgeUserEventsMetadata extends \Google\Model
{
  
  public $createTime;
  
  public $operationName;

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setOperationName($operationName)
  {
    $this->operationName = $operationName;
  }
  
  public function getOperationName()
  {
    return $this->operationName;
  }
}


class_alias(GoogleCloudRecommendationengineV1beta1PurgeUserEventsMetadata::class, 'Google_Service_RecommendationsAI_GoogleCloudRecommendationengineV1beta1PurgeUserEventsMetadata');
