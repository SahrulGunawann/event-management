<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1mainUploadConversationMetadata extends \Google\Model
{
  
  public $analysisOperation;
  protected $appliedRedactionConfigType = GoogleCloudContactcenterinsightsV1mainRedactionConfig::class;
  protected $appliedRedactionConfigDataType = '';
  
  public $createTime;
  
  public $endTime;
  protected $requestType = GoogleCloudContactcenterinsightsV1mainUploadConversationRequest::class;
  protected $requestDataType = '';

  
  public function setAnalysisOperation($analysisOperation)
  {
    $this->analysisOperation = $analysisOperation;
  }
  
  public function getAnalysisOperation()
  {
    return $this->analysisOperation;
  }
  
  public function setAppliedRedactionConfig(GoogleCloudContactcenterinsightsV1mainRedactionConfig $appliedRedactionConfig)
  {
    $this->appliedRedactionConfig = $appliedRedactionConfig;
  }
  
  public function getAppliedRedactionConfig()
  {
    return $this->appliedRedactionConfig;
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
  
  public function setRequest(GoogleCloudContactcenterinsightsV1mainUploadConversationRequest $request)
  {
    $this->request = $request;
  }
  
  public function getRequest()
  {
    return $this->request;
  }
}


class_alias(GoogleCloudContactcenterinsightsV1mainUploadConversationMetadata::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1mainUploadConversationMetadata');
