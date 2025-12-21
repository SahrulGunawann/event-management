<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1mainExportInsightsDataMetadata extends \Google\Collection
{
  protected $collection_key = 'partialErrors';
  
  public $completedExportCount;
  
  public $createTime;
  
  public $endTime;
  
  public $failedExportCount;
  protected $partialErrorsType = GoogleRpcStatus::class;
  protected $partialErrorsDataType = 'array';
  protected $requestType = GoogleCloudContactcenterinsightsV1mainExportInsightsDataRequest::class;
  protected $requestDataType = '';

  
  public function setCompletedExportCount($completedExportCount)
  {
    $this->completedExportCount = $completedExportCount;
  }
  
  public function getCompletedExportCount()
  {
    return $this->completedExportCount;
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
  
  public function setFailedExportCount($failedExportCount)
  {
    $this->failedExportCount = $failedExportCount;
  }
  
  public function getFailedExportCount()
  {
    return $this->failedExportCount;
  }
  
  public function setPartialErrors($partialErrors)
  {
    $this->partialErrors = $partialErrors;
  }
  
  public function getPartialErrors()
  {
    return $this->partialErrors;
  }
  
  public function setRequest(GoogleCloudContactcenterinsightsV1mainExportInsightsDataRequest $request)
  {
    $this->request = $request;
  }
  
  public function getRequest()
  {
    return $this->request;
  }
}


class_alias(GoogleCloudContactcenterinsightsV1mainExportInsightsDataMetadata::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1mainExportInsightsDataMetadata');
