<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1mainUploadConversationRequest extends \Google\Model
{
  protected $conversationType = GoogleCloudContactcenterinsightsV1mainConversation::class;
  protected $conversationDataType = '';
  
  public $conversationId;
  
  public $parent;
  protected $redactionConfigType = GoogleCloudContactcenterinsightsV1mainRedactionConfig::class;
  protected $redactionConfigDataType = '';
  protected $speechConfigType = GoogleCloudContactcenterinsightsV1mainSpeechConfig::class;
  protected $speechConfigDataType = '';

  
  public function setConversation(GoogleCloudContactcenterinsightsV1mainConversation $conversation)
  {
    $this->conversation = $conversation;
  }
  
  public function getConversation()
  {
    return $this->conversation;
  }
  
  public function setConversationId($conversationId)
  {
    $this->conversationId = $conversationId;
  }
  
  public function getConversationId()
  {
    return $this->conversationId;
  }
  
  public function setParent($parent)
  {
    $this->parent = $parent;
  }
  
  public function getParent()
  {
    return $this->parent;
  }
  
  public function setRedactionConfig(GoogleCloudContactcenterinsightsV1mainRedactionConfig $redactionConfig)
  {
    $this->redactionConfig = $redactionConfig;
  }
  
  public function getRedactionConfig()
  {
    return $this->redactionConfig;
  }
  
  public function setSpeechConfig(GoogleCloudContactcenterinsightsV1mainSpeechConfig $speechConfig)
  {
    $this->speechConfig = $speechConfig;
  }
  
  public function getSpeechConfig()
  {
    return $this->speechConfig;
  }
}


class_alias(GoogleCloudContactcenterinsightsV1mainUploadConversationRequest::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1mainUploadConversationRequest');
