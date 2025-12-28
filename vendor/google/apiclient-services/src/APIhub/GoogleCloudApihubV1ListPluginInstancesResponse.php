<?php


namespace Google\Service\APIhub;

class GoogleCloudApihubV1ListPluginInstancesResponse extends \Google\Collection
{
  protected $collection_key = 'pluginInstances';
  
  public $nextPageToken;
  protected $pluginInstancesType = GoogleCloudApihubV1PluginInstance::class;
  protected $pluginInstancesDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setPluginInstances($pluginInstances)
  {
    $this->pluginInstances = $pluginInstances;
  }
  
  public function getPluginInstances()
  {
    return $this->pluginInstances;
  }
}


class_alias(GoogleCloudApihubV1ListPluginInstancesResponse::class, 'Google_Service_APIhub_GoogleCloudApihubV1ListPluginInstancesResponse');
