<?php


namespace Google\Service\APIhub;

class GoogleCloudApihubV1ResourceConfig extends \Google\Model
{
  
  public const ACTION_TYPE_ACTION_TYPE_UNSPECIFIED = 'ACTION_TYPE_UNSPECIFIED';
  
  public const ACTION_TYPE_SYNC_METADATA = 'SYNC_METADATA';
  
  public const ACTION_TYPE_SYNC_RUNTIME_DATA = 'SYNC_RUNTIME_DATA';
  
  public $actionType;
  
  public $pubsubTopic;

  
  public function setActionType($actionType)
  {
    $this->actionType = $actionType;
  }
  
  public function getActionType()
  {
    return $this->actionType;
  }
  
  public function setPubsubTopic($pubsubTopic)
  {
    $this->pubsubTopic = $pubsubTopic;
  }
  
  public function getPubsubTopic()
  {
    return $this->pubsubTopic;
  }
}


class_alias(GoogleCloudApihubV1ResourceConfig::class, 'Google_Service_APIhub_GoogleCloudApihubV1ResourceConfig');
