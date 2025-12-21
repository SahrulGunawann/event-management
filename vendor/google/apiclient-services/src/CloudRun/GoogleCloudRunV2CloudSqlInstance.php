<?php


namespace Google\Service\CloudRun;

class GoogleCloudRunV2CloudSqlInstance extends \Google\Collection
{
  protected $collection_key = 'instances';
  
  public $instances;

  
  public function setInstances($instances)
  {
    $this->instances = $instances;
  }
  
  public function getInstances()
  {
    return $this->instances;
  }
}


class_alias(GoogleCloudRunV2CloudSqlInstance::class, 'Google_Service_CloudRun_GoogleCloudRunV2CloudSqlInstance');
