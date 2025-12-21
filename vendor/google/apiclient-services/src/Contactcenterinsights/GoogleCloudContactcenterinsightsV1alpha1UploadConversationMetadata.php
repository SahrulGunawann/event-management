<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1alpha1UploadConversationMetadata extends \Google\Model
{
  
  public $analysisOperation;
  protected $appliedRedactionConfigType = GoogleCloudContactcenterinsightsV1alpha1RedactionConfig::class;
  protected $appliedRedactionConfigDataType = '';
  
  public $createTime;
  
  public $endTime;
  protected $requestType = GoogleCloudContactcenterinsightsV1alpha1UploadConversationRequest::class;
  protected $requestDataType = '';

  
  public function setAnalysisOperation($analysisOperation)
  {
    $this->analysisOperation = $analysisOperation;
  }
  
  public function getAnalysisOperation()
  {
    return $this->analysisOperation;
  }
  
  public function setAppliedRedactionConfig(GoogleCloudContactcenterinsightsV1alpha1RedactionConfig $appliedRedactionConfig)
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
  
  public function setRequest(GoogleCloudContactcenterinsightsV1alpha1UploadConversationRequest $request)
  {
    $this->request = $request;
  }
  
  public function getRequest()
  {
    return $this->request;
  }
}


class_alias(GoogleCloudContactcenterinsightsV1alpha1UploadConversationMetadata::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1alpha1UploadConversationMetadata');
