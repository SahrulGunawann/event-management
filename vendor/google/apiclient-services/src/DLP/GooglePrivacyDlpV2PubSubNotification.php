<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2PubSubNotification extends \Google\Model
{
  
  public const DETAIL_OF_MESSAGE_DETAIL_LEVEL_UNSPECIFIED = 'DETAIL_LEVEL_UNSPECIFIED';
  
  public const DETAIL_OF_MESSAGE_TABLE_PROFILE = 'TABLE_PROFILE';
  
  public const DETAIL_OF_MESSAGE_RESOURCE_NAME = 'RESOURCE_NAME';
  
  public const DETAIL_OF_MESSAGE_FILE_STORE_PROFILE = 'FILE_STORE_PROFILE';
  
  public const EVENT_EVENT_TYPE_UNSPECIFIED = 'EVENT_TYPE_UNSPECIFIED';
  
  public const EVENT_NEW_PROFILE = 'NEW_PROFILE';
  
  public const EVENT_CHANGED_PROFILE = 'CHANGED_PROFILE';
  
  public const EVENT_SCORE_INCREASED = 'SCORE_INCREASED';
  
  public const EVENT_ERROR_CHANGED = 'ERROR_CHANGED';
  
  public $detailOfMessage;
  
  public $event;
  protected $pubsubConditionType = GooglePrivacyDlpV2DataProfilePubSubCondition::class;
  protected $pubsubConditionDataType = '';
  
  public $topic;

  
  public function setDetailOfMessage($detailOfMessage)
  {
    $this->detailOfMessage = $detailOfMessage;
  }
  
  public function getDetailOfMessage()
  {
    return $this->detailOfMessage;
  }
  
  public function setEvent($event)
  {
    $this->event = $event;
  }
  
  public function getEvent()
  {
    return $this->event;
  }
  
  public function setPubsubCondition(GooglePrivacyDlpV2DataProfilePubSubCondition $pubsubCondition)
  {
    $this->pubsubCondition = $pubsubCondition;
  }
  
  public function getPubsubCondition()
  {
    return $this->pubsubCondition;
  }
  
  public function setTopic($topic)
  {
    $this->topic = $topic;
  }
  
  public function getTopic()
  {
    return $this->topic;
  }
}


class_alias(GooglePrivacyDlpV2PubSubNotification::class, 'Google_Service_DLP_GooglePrivacyDlpV2PubSubNotification');
