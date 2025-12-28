<?php


namespace Google\Service\APIhub;

class GoogleCloudApihubV1DisablePluginInstanceActionRequest extends \Google\Model
{
  
  public $actionId;

  
  public function setActionId($actionId)
  {
    $this->actionId = $actionId;
  }
  
  public function getActionId()
  {
    return $this->actionId;
  }
}


class_alias(GoogleCloudApihubV1DisablePluginInstanceActionRequest::class, 'Google_Service_APIhub_GoogleCloudApihubV1DisablePluginInstanceActionRequest');
