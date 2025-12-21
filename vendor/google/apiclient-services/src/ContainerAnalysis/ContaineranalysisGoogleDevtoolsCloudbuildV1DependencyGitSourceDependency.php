<?php


namespace Google\Service\ContainerAnalysis;

class ContaineranalysisGoogleDevtoolsCloudbuildV1DependencyGitSourceDependency extends \Google\Model
{
  
  public $depth;
  
  public $destPath;
  
  public $recurseSubmodules;
  protected $repositoryType = ContaineranalysisGoogleDevtoolsCloudbuildV1DependencyGitSourceRepository::class;
  protected $repositoryDataType = '';
  
  public $revision;

  
  public function setDepth($depth)
  {
    $this->depth = $depth;
  }
  
  public function getDepth()
  {
    return $this->depth;
  }
  
  public function setDestPath($destPath)
  {
    $this->destPath = $destPath;
  }
  
  public function getDestPath()
  {
    return $this->destPath;
  }
  
  public function setRecurseSubmodules($recurseSubmodules)
  {
    $this->recurseSubmodules = $recurseSubmodules;
  }
  
  public function getRecurseSubmodules()
  {
    return $this->recurseSubmodules;
  }
  
  public function setRepository(ContaineranalysisGoogleDevtoolsCloudbuildV1DependencyGitSourceRepository $repository)
  {
    $this->repository = $repository;
  }
  
  public function getRepository()
  {
    return $this->repository;
  }
  
  public function setRevision($revision)
  {
    $this->revision = $revision;
  }
  
  public function getRevision()
  {
    return $this->revision;
  }
}


class_alias(ContaineranalysisGoogleDevtoolsCloudbuildV1DependencyGitSourceDependency::class, 'Google_Service_ContainerAnalysis_ContaineranalysisGoogleDevtoolsCloudbuildV1DependencyGitSourceDependency');
