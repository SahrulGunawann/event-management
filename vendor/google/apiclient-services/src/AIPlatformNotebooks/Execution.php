<?php


namespace Google\Service\AIPlatformNotebooks;

class Execution extends \Google\Model
{
  
  public $createTime;
  
  public $description;
  
  public $displayName;
  protected $executionTemplateType = ExecutionTemplate::class;
  protected $executionTemplateDataType = '';
  public $executionTemplate;
  
  public $jobUri;
  
  public $name;
  
  public $outputNotebookFile;
  
  public $state;
  
  public $updateTime;

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setExecutionTemplate(ExecutionTemplate $executionTemplate)
  {
    $this->executionTemplate = $executionTemplate;
  }
  
  public function getExecutionTemplate()
  {
    return $this->executionTemplate;
  }
  
  public function setJobUri($jobUri)
  {
    $this->jobUri = $jobUri;
  }
  
  public function getJobUri()
  {
    return $this->jobUri;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setOutputNotebookFile($outputNotebookFile)
  {
    $this->outputNotebookFile = $outputNotebookFile;
  }
  
  public function getOutputNotebookFile()
  {
    return $this->outputNotebookFile;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
}


class_alias(Execution::class, 'Google_Service_AIPlatformNotebooks_Execution');
