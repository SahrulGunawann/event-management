<?php


namespace Google\Service\CloudRun;

class GoogleCloudRunV2Overrides extends \Google\Collection
{
  protected $collection_key = 'containerOverrides';
  protected $containerOverridesType = GoogleCloudRunV2ContainerOverride::class;
  protected $containerOverridesDataType = 'array';
  
  public $taskCount;
  
  public $timeout;

  
  public function setContainerOverrides($containerOverrides)
  {
    $this->containerOverrides = $containerOverrides;
  }
  
  public function getContainerOverrides()
  {
    return $this->containerOverrides;
  }
  
  public function setTaskCount($taskCount)
  {
    $this->taskCount = $taskCount;
  }
  
  public function getTaskCount()
  {
    return $this->taskCount;
  }
  
  public function setTimeout($timeout)
  {
    $this->timeout = $timeout;
  }
  
  public function getTimeout()
  {
    return $this->timeout;
  }
}


class_alias(GoogleCloudRunV2Overrides::class, 'Google_Service_CloudRun_GoogleCloudRunV2Overrides');
