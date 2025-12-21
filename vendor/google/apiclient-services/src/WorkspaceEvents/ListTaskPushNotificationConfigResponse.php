<?php


namespace Google\Service\WorkspaceEvents;

class ListTaskPushNotificationConfigResponse extends \Google\Collection
{
  protected $collection_key = 'configs';
  protected $configsType = TaskPushNotificationConfig::class;
  protected $configsDataType = 'array';
  
  public $nextPageToken;

  
  public function setConfigs($configs)
  {
    $this->configs = $configs;
  }
  
  public function getConfigs()
  {
    return $this->configs;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
}


class_alias(ListTaskPushNotificationConfigResponse::class, 'Google_Service_WorkspaceEvents_ListTaskPushNotificationConfigResponse');
