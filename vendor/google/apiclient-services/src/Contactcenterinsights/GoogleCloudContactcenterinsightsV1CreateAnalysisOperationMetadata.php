<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1CreateAnalysisOperationMetadata extends \Google\Model
{
  protected $annotatorSelectorType = GoogleCloudContactcenterinsightsV1AnnotatorSelector::class;
  protected $annotatorSelectorDataType = '';
  
  public $conversation;
  
  public $createTime;
  
  public $endTime;

  
  public function setAnnotatorSelector(GoogleCloudContactcenterinsightsV1AnnotatorSelector $annotatorSelector)
  {
    $this->annotatorSelector = $annotatorSelector;
  }
  
  public function getAnnotatorSelector()
  {
    return $this->annotatorSelector;
  }
  
  public function setConversation($conversation)
  {
    $this->conversation = $conversation;
  }
  
  public function getConversation()
  {
    return $this->conversation;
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
}


class_alias(GoogleCloudContactcenterinsightsV1CreateAnalysisOperationMetadata::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1CreateAnalysisOperationMetadata');
