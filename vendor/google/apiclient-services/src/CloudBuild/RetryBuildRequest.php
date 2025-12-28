<?php


namespace Google\Service\CloudBuild;

class RetryBuildRequest extends \Google\Model
{
  
  public $id;
  
  public $name;
  
  public $projectId;

  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setProjectId($projectId)
  {
    $this->projectId = $projectId;
  }
  
  public function getProjectId()
  {
    return $this->projectId;
  }
}


class_alias(RetryBuildRequest::class, 'Google_Service_CloudBuild_RetryBuildRequest');
