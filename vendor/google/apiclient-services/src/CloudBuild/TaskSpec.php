<?php


namespace Google\Service\CloudBuild;

class TaskSpec extends \Google\Collection
{
  protected $collection_key = 'workspaces';
  
  public $description;
  
  public $managedSidecars;
  protected $paramsType = ParamSpec::class;
  protected $paramsDataType = 'array';
  protected $resultsType = TaskResult::class;
  protected $resultsDataType = 'array';
  protected $sidecarsType = Sidecar::class;
  protected $sidecarsDataType = 'array';
  protected $stepTemplateType = StepTemplate::class;
  protected $stepTemplateDataType = '';
  protected $stepsType = Step::class;
  protected $stepsDataType = 'array';
  protected $volumesType = VolumeSource::class;
  protected $volumesDataType = 'array';
  protected $workspacesType = WorkspaceDeclaration::class;
  protected $workspacesDataType = 'array';

  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setManagedSidecars($managedSidecars)
  {
    $this->managedSidecars = $managedSidecars;
  }
  
  public function getManagedSidecars()
  {
    return $this->managedSidecars;
  }
  
  public function setParams($params)
  {
    $this->params = $params;
  }
  
  public function getParams()
  {
    return $this->params;
  }
  
  public function setResults($results)
  {
    $this->results = $results;
  }
  
  public function getResults()
  {
    return $this->results;
  }
  
  public function setSidecars($sidecars)
  {
    $this->sidecars = $sidecars;
  }
  
  public function getSidecars()
  {
    return $this->sidecars;
  }
  
  public function setStepTemplate(StepTemplate $stepTemplate)
  {
    $this->stepTemplate = $stepTemplate;
  }
  
  public function getStepTemplate()
  {
    return $this->stepTemplate;
  }
  
  public function setSteps($steps)
  {
    $this->steps = $steps;
  }
  
  public function getSteps()
  {
    return $this->steps;
  }
  
  public function setVolumes($volumes)
  {
    $this->volumes = $volumes;
  }
  
  public function getVolumes()
  {
    return $this->volumes;
  }
  
  public function setWorkspaces($workspaces)
  {
    $this->workspaces = $workspaces;
  }
  
  public function getWorkspaces()
  {
    return $this->workspaces;
  }
}


class_alias(TaskSpec::class, 'Google_Service_CloudBuild_TaskSpec');
