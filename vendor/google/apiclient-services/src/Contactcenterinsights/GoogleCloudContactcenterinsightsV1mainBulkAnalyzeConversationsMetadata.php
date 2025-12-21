<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1mainBulkAnalyzeConversationsMetadata extends \Google\Collection
{
  protected $collection_key = 'partialErrors';
  
  public $completedAnalysesCount;
  
  public $createTime;
  
  public $endTime;
  
  public $failedAnalysesCount;
  protected $partialErrorsType = GoogleRpcStatus::class;
  protected $partialErrorsDataType = 'array';
  protected $requestType = GoogleCloudContactcenterinsightsV1mainBulkAnalyzeConversationsRequest::class;
  protected $requestDataType = '';
  
  public $totalRequestedAnalysesCount;

  
  public function setCompletedAnalysesCount($completedAnalysesCount)
  {
    $this->completedAnalysesCount = $completedAnalysesCount;
  }
  
  public function getCompletedAnalysesCount()
  {
    return $this->completedAnalysesCount;
  }
  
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
  
  public function setFailedAnalysesCount($failedAnalysesCount)
  {
    $this->failedAnalysesCount = $failedAnalysesCount;
  }
  
  public function getFailedAnalysesCount()
  {
    return $this->failedAnalysesCount;
  }
  
  public function setPartialErrors($partialErrors)
  {
    $this->partialErrors = $partialErrors;
  }
  
  public function getPartialErrors()
  {
    return $this->partialErrors;
  }
  
  public function setRequest(GoogleCloudContactcenterinsightsV1mainBulkAnalyzeConversationsRequest $request)
  {
    $this->request = $request;
  }
  
  public function getRequest()
  {
    return $this->request;
  }
  
  public function setTotalRequestedAnalysesCount($totalRequestedAnalysesCount)
  {
    $this->totalRequestedAnalysesCount = $totalRequestedAnalysesCount;
  }
  
  public function getTotalRequestedAnalysesCount()
  {
    return $this->totalRequestedAnalysesCount;
  }
}


class_alias(GoogleCloudContactcenterinsightsV1mainBulkAnalyzeConversationsMetadata::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1mainBulkAnalyzeConversationsMetadata');
