<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1mainConversationQualityMetadata extends \Google\Collection
{
  protected $collection_key = 'feedbackLabels';
  protected $agentInfoType = GoogleCloudContactcenterinsightsV1mainConversationQualityMetadataAgentInfo::class;
  protected $agentInfoDataType = 'array';
  
  public $customerSatisfactionRating;
  protected $feedbackLabelsType = GoogleCloudContactcenterinsightsV1mainFeedbackLabel::class;
  protected $feedbackLabelsDataType = 'array';
  
  public $menuPath;
  
  public $waitDuration;

  
  public function setAgentInfo($agentInfo)
  {
    $this->agentInfo = $agentInfo;
  }
  
  public function getAgentInfo()
  {
    return $this->agentInfo;
  }
  
  public function setCustomerSatisfactionRating($customerSatisfactionRating)
  {
    $this->customerSatisfactionRating = $customerSatisfactionRating;
  }
  
  public function getCustomerSatisfactionRating()
  {
    return $this->customerSatisfactionRating;
  }
  
  public function setFeedbackLabels($feedbackLabels)
  {
    $this->feedbackLabels = $feedbackLabels;
  }
  
  public function getFeedbackLabels()
  {
    return $this->feedbackLabels;
  }
  
  public function setMenuPath($menuPath)
  {
    $this->menuPath = $menuPath;
  }
  
  public function getMenuPath()
  {
    return $this->menuPath;
  }
  
  public function setWaitDuration($waitDuration)
  {
    $this->waitDuration = $waitDuration;
  }
  
  public function getWaitDuration()
  {
    return $this->waitDuration;
  }
}


class_alias(GoogleCloudContactcenterinsightsV1mainConversationQualityMetadata::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1mainConversationQualityMetadata');
