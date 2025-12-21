<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1UpdateQaQuestionTagMetadata extends \Google\Model
{
  
  public $createTime;
  
  public $endTime;
  protected $requestType = GoogleCloudContactcenterinsightsV1UpdateQaQuestionTagRequest::class;
  protected $requestDataType = '';

  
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
  
  public function setRequest(GoogleCloudContactcenterinsightsV1UpdateQaQuestionTagRequest $request)
  {
    $this->request = $request;
  }
  
  public function getRequest()
  {
    return $this->request;
  }
}


class_alias(GoogleCloudContactcenterinsightsV1UpdateQaQuestionTagMetadata::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1UpdateQaQuestionTagMetadata');
