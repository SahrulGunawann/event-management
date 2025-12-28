<?php


namespace Google\Service\CloudRetail;

class GoogleCloudRetailV2alphaImportMetadata extends \Google\Model
{
  
  public $createTime;
  
  public $failureCount;
  
  public $notificationPubsubTopic;
  
  public $requestId;
  
  public $successCount;
  protected $transformedUserEventsMetadataType = GoogleCloudRetailV2alphaTransformedUserEventsMetadata::class;
  protected $transformedUserEventsMetadataDataType = '';
  
  public $updateTime;

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setFailureCount($failureCount)
  {
    $this->failureCount = $failureCount;
  }
  
  public function getFailureCount()
  {
    return $this->failureCount;
  }
  
  public function setNotificationPubsubTopic($notificationPubsubTopic)
  {
    $this->notificationPubsubTopic = $notificationPubsubTopic;
  }
  
  public function getNotificationPubsubTopic()
  {
    return $this->notificationPubsubTopic;
  }
  
  public function setRequestId($requestId)
  {
    $this->requestId = $requestId;
  }
  
  public function getRequestId()
  {
    return $this->requestId;
  }
  
  public function setSuccessCount($successCount)
  {
    $this->successCount = $successCount;
  }
  
  public function getSuccessCount()
  {
    return $this->successCount;
  }
  
  public function setTransformedUserEventsMetadata(GoogleCloudRetailV2alphaTransformedUserEventsMetadata $transformedUserEventsMetadata)
  {
    $this->transformedUserEventsMetadata = $transformedUserEventsMetadata;
  }
  
  public function getTransformedUserEventsMetadata()
  {
    return $this->transformedUserEventsMetadata;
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


class_alias(GoogleCloudRetailV2alphaImportMetadata::class, 'Google_Service_CloudRetail_GoogleCloudRetailV2alphaImportMetadata');
