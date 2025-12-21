<?php


namespace Google\Service\APIhub;

class GoogleCloudApihubV1ListPluginsResponse extends \Google\Collection
{
  protected $collection_key = 'plugins';
  
  public $nextPageToken;
  protected $pluginsType = GoogleCloudApihubV1Plugin::class;
  protected $pluginsDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setPlugins($plugins)
  {
    $this->plugins = $plugins;
  }
  
  public function getPlugins()
  {
    return $this->plugins;
  }
}


class_alias(GoogleCloudApihubV1ListPluginsResponse::class, 'Google_Service_APIhub_GoogleCloudApihubV1ListPluginsResponse');
