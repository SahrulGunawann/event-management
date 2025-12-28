<?php


namespace Google\Service\CloudRun;

class GoogleCloudRunOpV2CloudSqlInstance extends \Google\Collection
{
  protected $collection_key = 'connections';
  
  public $connections;

  
  public function setConnections($connections)
  {
    $this->connections = $connections;
  }
  
  public function getConnections()
  {
    return $this->connections;
  }
}


class_alias(GoogleCloudRunOpV2CloudSqlInstance::class, 'Google_Service_CloudRun_GoogleCloudRunOpV2CloudSqlInstance');
