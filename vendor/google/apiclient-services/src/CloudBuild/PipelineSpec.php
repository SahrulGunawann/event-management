<?php


namespace Google\Service\CloudBuild;

class PipelineSpec extends \Google\Collection
{
  protected $collection_key = 'workspaces';
  protected $finallyTasksType = PipelineTask::class;
  protected $finallyTasksDataType = 'array';
  
  public $generatedYaml;
  protected $paramsType = ParamSpec::class;
  protected $paramsDataType = 'array';
  protected $resultsType = PipelineResult::class;
  protected $resultsDataType = 'array';
  protected $tasksType = PipelineTask::class;
  protected $tasksDataType = 'array';
  protected $workspacesType = PipelineWorkspaceDeclaration::class;
  protected $workspacesDataType = 'array';

  
  public function setFinallyTasks($finallyTasks)
  {
    $this->finallyTasks = $finallyTasks;
  }
  
  public function getFinallyTasks()
  {
    return $this->finallyTasks;
  }
  
  public function setGeneratedYaml($generatedYaml)
  {
    $this->generatedYaml = $generatedYaml;
  }
  
  public function getGeneratedYaml()
  {
    return $this->generatedYaml;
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
  
  public function setTasks($tasks)
  {
    $this->tasks = $tasks;
  }
  
  public function getTasks()
  {
    return $this->tasks;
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


class_alias(PipelineSpec::class, 'Google_Service_CloudBuild_PipelineSpec');
