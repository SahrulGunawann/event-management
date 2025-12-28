<?php


namespace Google\Service\CloudBuild;

class PipelineTask extends \Google\Collection
{
  protected $collection_key = 'workspaces';
  
  public $name;
  protected $paramsType = Param::class;
  protected $paramsDataType = 'array';
  
  public $retries;
  
  public $runAfter;
  protected $taskRefType = TaskRef::class;
  protected $taskRefDataType = '';
  protected $taskSpecType = EmbeddedTask::class;
  protected $taskSpecDataType = '';
  
  public $timeout;
  protected $whenExpressionsType = WhenExpression::class;
  protected $whenExpressionsDataType = 'array';
  protected $workspacesType = WorkspacePipelineTaskBinding::class;
  protected $workspacesDataType = 'array';

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setParams($params)
  {
    $this->params = $params;
  }
  
  public function getParams()
  {
    return $this->params;
  }
  
  public function setRetries($retries)
  {
    $this->retries = $retries;
  }
  
  public function getRetries()
  {
    return $this->retries;
  }
  
  public function setRunAfter($runAfter)
  {
    $this->runAfter = $runAfter;
  }
  
  public function getRunAfter()
  {
    return $this->runAfter;
  }
  
  public function setTaskRef(TaskRef $taskRef)
  {
    $this->taskRef = $taskRef;
  }
  
  public function getTaskRef()
  {
    return $this->taskRef;
  }
  
  public function setTaskSpec(EmbeddedTask $taskSpec)
  {
    $this->taskSpec = $taskSpec;
  }
  
  public function getTaskSpec()
  {
    return $this->taskSpec;
  }
  
  public function setTimeout($timeout)
  {
    $this->timeout = $timeout;
  }
  
  public function getTimeout()
  {
    return $this->timeout;
  }
  
  public function setWhenExpressions($whenExpressions)
  {
    $this->whenExpressions = $whenExpressions;
  }
  
  public function getWhenExpressions()
  {
    return $this->whenExpressions;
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


class_alias(PipelineTask::class, 'Google_Service_CloudBuild_PipelineTask');
