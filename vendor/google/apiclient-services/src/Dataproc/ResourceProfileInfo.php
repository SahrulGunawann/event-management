<?php


namespace Google\Service\Dataproc;

class ResourceProfileInfo extends \Google\Model
{
  protected $executorResourcesType = ExecutorResourceRequest::class;
  protected $executorResourcesDataType = 'map';
  
  public $resourceProfileId;
  protected $taskResourcesType = TaskResourceRequest::class;
  protected $taskResourcesDataType = 'map';

  
  public function setExecutorResources($executorResources)
  {
    $this->executorResources = $executorResources;
  }
  
  public function getExecutorResources()
  {
    return $this->executorResources;
  }
  
  public function setResourceProfileId($resourceProfileId)
  {
    $this->resourceProfileId = $resourceProfileId;
  }
  
  public function getResourceProfileId()
  {
    return $this->resourceProfileId;
  }
  
  public function setTaskResources($taskResources)
  {
    $this->taskResources = $taskResources;
  }
  
  public function getTaskResources()
  {
    return $this->taskResources;
  }
}


class_alias(ResourceProfileInfo::class, 'Google_Service_Dataproc_ResourceProfileInfo');
