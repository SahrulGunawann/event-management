<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowV2beta1ClearSuggestionFeatureConfigOperationMetadata extends \Google\Model
{
  
  public const PARTICIPANT_ROLE_ROLE_UNSPECIFIED = 'ROLE_UNSPECIFIED';
  
  public const PARTICIPANT_ROLE_HUMAN_AGENT = 'HUMAN_AGENT';
  
  public const PARTICIPANT_ROLE_AUTOMATED_AGENT = 'AUTOMATED_AGENT';
  
  public const PARTICIPANT_ROLE_END_USER = 'END_USER';
  
  public const SUGGESTION_FEATURE_TYPE_TYPE_UNSPECIFIED = 'TYPE_UNSPECIFIED';
  
  public const SUGGESTION_FEATURE_TYPE_ARTICLE_SUGGESTION = 'ARTICLE_SUGGESTION';
  
  public const SUGGESTION_FEATURE_TYPE_FAQ = 'FAQ';
  
  public const SUGGESTION_FEATURE_TYPE_SMART_REPLY = 'SMART_REPLY';
  
  public const SUGGESTION_FEATURE_TYPE_DIALOGFLOW_ASSIST = 'DIALOGFLOW_ASSIST';
  
  public const SUGGESTION_FEATURE_TYPE_CONVERSATION_SUMMARIZATION = 'CONVERSATION_SUMMARIZATION';
  
  public const SUGGESTION_FEATURE_TYPE_KNOWLEDGE_SEARCH = 'KNOWLEDGE_SEARCH';
  
  public const SUGGESTION_FEATURE_TYPE_KNOWLEDGE_ASSIST = 'KNOWLEDGE_ASSIST';
  
  public $conversationProfile;
  
  public $createTime;
  
  public $participantRole;
  
  public $suggestionFeatureType;

  
  public function setConversationProfile($conversationProfile)
  {
    $this->conversationProfile = $conversationProfile;
  }
  
  public function getConversationProfile()
  {
    return $this->conversationProfile;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setParticipantRole($participantRole)
  {
    $this->participantRole = $participantRole;
  }
  
  public function getParticipantRole()
  {
    return $this->participantRole;
  }
  
  public function setSuggestionFeatureType($suggestionFeatureType)
  {
    $this->suggestionFeatureType = $suggestionFeatureType;
  }
  
  public function getSuggestionFeatureType()
  {
    return $this->suggestionFeatureType;
  }
}


class_alias(GoogleCloudDialogflowV2beta1ClearSuggestionFeatureConfigOperationMetadata::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowV2beta1ClearSuggestionFeatureConfigOperationMetadata');
