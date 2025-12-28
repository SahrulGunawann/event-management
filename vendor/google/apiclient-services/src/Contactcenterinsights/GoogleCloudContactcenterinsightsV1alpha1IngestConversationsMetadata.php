<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1alpha1IngestConversationsMetadata extends \Google\Collection
{
  protected $collection_key = 'sampledConversations';
  
  public $createTime;
  
  public $endTime;
  protected $ingestConversationsStatsType = GoogleCloudContactcenterinsightsV1alpha1IngestConversationsMetadataIngestConversationsStats::class;
  protected $ingestConversationsStatsDataType = '';
  protected $partialErrorsType = GoogleRpcStatus::class;
  protected $partialErrorsDataType = 'array';
  protected $requestType = GoogleCloudContactcenterinsightsV1alpha1IngestConversationsRequest::class;
  protected $requestDataType = '';
  
  public $sampledConversations;

  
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
  
  public function setIngestConversationsStats(GoogleCloudContactcenterinsightsV1alpha1IngestConversationsMetadataIngestConversationsStats $ingestConversationsStats)
  {
    $this->ingestConversationsStats = $ingestConversationsStats;
  }
  
  public function getIngestConversationsStats()
  {
    return $this->ingestConversationsStats;
  }
  
  public function setPartialErrors($partialErrors)
  {
    $this->partialErrors = $partialErrors;
  }
  
  public function getPartialErrors()
  {
    return $this->partialErrors;
  }
  
  public function setRequest(GoogleCloudContactcenterinsightsV1alpha1IngestConversationsRequest $request)
  {
    $this->request = $request;
  }
  
  public function getRequest()
  {
    return $this->request;
  }
  
  public function setSampledConversations($sampledConversations)
  {
    $this->sampledConversations = $sampledConversations;
  }
  
  public function getSampledConversations()
  {
    return $this->sampledConversations;
  }
}


class_alias(GoogleCloudContactcenterinsightsV1alpha1IngestConversationsMetadata::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1alpha1IngestConversationsMetadata');
