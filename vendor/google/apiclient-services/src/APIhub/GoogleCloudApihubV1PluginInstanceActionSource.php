<?php


namespace Google\Service\APIhub;

class GoogleCloudApihubV1PluginInstanceActionSource extends \Google\Model
{
  
  public $actionId;
  
  public $pluginInstance;

  
  public function setActionId($actionId)
  {
    $this->actionId = $actionId;
  }
  
  public function getActionId()
  {
    return $this->actionId;
  }
  
  public function setPluginInstance($pluginInstance)
  {
    $this->pluginInstance = $pluginInstance;
  }
  
  public function getPluginInstance()
  {
    return $this->pluginInstance;
  }
}


class_alias(GoogleCloudApihubV1PluginInstanceActionSource::class, 'Google_Service_APIhub_GoogleCloudApihubV1PluginInstanceActionSource');
