<?php


namespace Google\Service\CloudBuild;

class WorkspacePipelineTaskBinding extends \Google\Model
{
  
  public $name;
  
  public $subPath;
  
  public $workspace;

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setSubPath($subPath)
  {
    $this->subPath = $subPath;
  }
  
  public function getSubPath()
  {
    return $this->subPath;
  }
  
  public function setWorkspace($workspace)
  {
    $this->workspace = $workspace;
  }
  
  public function getWorkspace()
  {
    return $this->workspace;
  }
}


class_alias(WorkspacePipelineTaskBinding::class, 'Google_Service_CloudBuild_WorkspacePipelineTaskBinding');
