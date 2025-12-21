<?php


namespace Google\Service\ContainerAnalysis;

class ContaineranalysisGoogleDevtoolsCloudbuildV1Dependency extends \Google\Model
{
  
  public $empty;
  protected $gitSourceType = ContaineranalysisGoogleDevtoolsCloudbuildV1DependencyGitSourceDependency::class;
  protected $gitSourceDataType = '';

  
  public function setEmpty($empty)
  {
    $this->empty = $empty;
  }
  
  public function getEmpty()
  {
    return $this->empty;
  }
  
  public function setGitSource(ContaineranalysisGoogleDevtoolsCloudbuildV1DependencyGitSourceDependency $gitSource)
  {
    $this->gitSource = $gitSource;
  }
  
  public function getGitSource()
  {
    return $this->gitSource;
  }
}


class_alias(ContaineranalysisGoogleDevtoolsCloudbuildV1Dependency::class, 'Google_Service_ContainerAnalysis_ContaineranalysisGoogleDevtoolsCloudbuildV1Dependency');
