<?php


namespace Google\Service\CloudRetail;

class GoogleCloudRetailV2ConversationalSearchRequestConversationalFilteringSpec extends \Google\Model
{
  
  public const CONVERSATIONAL_FILTERING_MODE_MODE_UNSPECIFIED = 'MODE_UNSPECIFIED';
  
  public const CONVERSATIONAL_FILTERING_MODE_DISABLED = 'DISABLED';
  
  public const CONVERSATIONAL_FILTERING_MODE_ENABLED = 'ENABLED';
  
  public const CONVERSATIONAL_FILTERING_MODE_CONVERSATIONAL_FILTER_ONLY = 'CONVERSATIONAL_FILTER_ONLY';
  
  public $conversationalFilteringMode;
  
  public $enableConversationalFiltering;
  protected $userAnswerType = GoogleCloudRetailV2ConversationalSearchRequestUserAnswer::class;
  protected $userAnswerDataType = '';

  
  public function setConversationalFilteringMode($conversationalFilteringMode)
  {
    $this->conversationalFilteringMode = $conversationalFilteringMode;
  }
  
  public function getConversationalFilteringMode()
  {
    return $this->conversationalFilteringMode;
  }
  
  public function setEnableConversationalFiltering($enableConversationalFiltering)
  {
    $this->enableConversationalFiltering = $enableConversationalFiltering;
  }
  
  public function getEnableConversationalFiltering()
  {
    return $this->enableConversationalFiltering;
  }
  
  public function setUserAnswer(GoogleCloudRetailV2ConversationalSearchRequestUserAnswer $userAnswer)
  {
    $this->userAnswer = $userAnswer;
  }
  
  public function getUserAnswer()
  {
    return $this->userAnswer;
  }
}


class_alias(GoogleCloudRetailV2ConversationalSearchRequestConversationalFilteringSpec::class, 'Google_Service_CloudRetail_GoogleCloudRetailV2ConversationalSearchRequestConversationalFilteringSpec');
