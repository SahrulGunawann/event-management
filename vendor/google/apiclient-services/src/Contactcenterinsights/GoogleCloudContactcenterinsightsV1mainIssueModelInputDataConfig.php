<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1mainIssueModelInputDataConfig extends \Google\Model
{
  
  public const MEDIUM_MEDIUM_UNSPECIFIED = 'MEDIUM_UNSPECIFIED';
  
  public const MEDIUM_PHONE_CALL = 'PHONE_CALL';
  
  public const MEDIUM_CHAT = 'CHAT';
  
  public $filter;
  
  public $medium;
  
  public $trainingConversationsCount;

  
  public function setFilter($filter)
  {
    $this->filter = $filter;
  }
  
  public function getFilter()
  {
    return $this->filter;
  }
  
  public function setMedium($medium)
  {
    $this->medium = $medium;
  }
  
  public function getMedium()
  {
    return $this->medium;
  }
  
  public function setTrainingConversationsCount($trainingConversationsCount)
  {
    $this->trainingConversationsCount = $trainingConversationsCount;
  }
  
  public function getTrainingConversationsCount()
  {
    return $this->trainingConversationsCount;
  }
}


class_alias(GoogleCloudContactcenterinsightsV1mainIssueModelInputDataConfig::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1mainIssueModelInputDataConfig');
