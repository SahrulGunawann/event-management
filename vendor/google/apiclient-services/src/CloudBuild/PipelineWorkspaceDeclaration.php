<?php


namespace Google\Service\CloudBuild;

class PipelineWorkspaceDeclaration extends \Google\Model
{
  
  public $description;
  
  public $name;
  
  public $optional;

  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setOptional($optional)
  {
    $this->optional = $optional;
  }
  
  public function getOptional()
  {
    return $this->optional;
  }
}


class_alias(PipelineWorkspaceDeclaration::class, 'Google_Service_CloudBuild_PipelineWorkspaceDeclaration');
