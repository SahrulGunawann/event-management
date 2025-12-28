<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1alpha1SampleConversationsMetadata extends \Google\Collection
{
  protected $collection_key = 'partialErrors';
  
  public $createTime;
  
  public $endTime;
  protected $partialErrorsType = GoogleRpcStatus::class;
  protected $partialErrorsDataType = 'array';
  protected $requestType = GoogleCloudContactcenterinsightsV1alpha1SampleConversationsRequest::class;
  protected $requestDataType = '';
  protected $sampleConversationsStatsType = GoogleCloudContactcenterinsightsV1alpha1SampleConversationsMetadataSampleConversationsStats::class;
  protected $sampleConversationsStatsDataType = '';

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setEndTime($endTime)
  {
    $this->endTime = $endTime;
  }
  
  public function getEndTime()
  {
    return $this->endTime;
  }
  
  public function setPartialErrors($partialErrors)
  {
    $this->partialErrors = $partialErrors;
  }
  
  public function getPartialErrors()
  {
    return $this->partialErrors;
  }
  
  public function setRequest(GoogleCloudContactcenterinsightsV1alpha1SampleConversationsRequest $request)
  {
    $this->request = $request;
  }
  
  public function getRequest()
  {
    return $this->request;
  }
  
  public function setSampleConversationsStats(GoogleCloudContactcenterinsightsV1alpha1SampleConversationsMetadataSampleConversationsStats $sampleConversationsStats)
  {
    $this->sampleConversationsStats = $sampleConversationsStats;
  }
  
  public function getSampleConversationsStats()
  {
    return $this->sampleConversationsStats;
  }
}


class_alias(GoogleCloudContactcenterinsightsV1alpha1SampleConversationsMetadata::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1alpha1SampleConversationsMetadata');
