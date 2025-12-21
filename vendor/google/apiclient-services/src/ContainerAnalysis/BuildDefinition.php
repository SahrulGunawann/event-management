<?php


namespace Google\Service\ContainerAnalysis;

class BuildDefinition extends \Google\Collection
{
  protected $collection_key = 'resolvedDependencies';
  
  public $buildType;
  
  public $externalParameters;
  
  public $internalParameters;
  protected $resolvedDependenciesType = ResourceDescriptor::class;
  protected $resolvedDependenciesDataType = 'array';

  
  public function setBuildType($buildType)
  {
    $this->buildType = $buildType;
  }
  
  public function getBuildType()
  {
    return $this->buildType;
  }
  
  public function setExternalParameters($externalParameters)
  {
    $this->externalParameters = $externalParameters;
  }
  
  public function getExternalParameters()
  {
    return $this->externalParameters;
  }
  
  public function setInternalParameters($internalParameters)
  {
    $this->internalParameters = $internalParameters;
  }
  
  public function getInternalParameters()
  {
    return $this->internalParameters;
  }
  
  public function setResolvedDependencies($resolvedDependencies)
  {
    $this->resolvedDependencies = $resolvedDependencies;
  }
  
  public function getResolvedDependencies()
  {
    return $this->resolvedDependencies;
  }
}


class_alias(BuildDefinition::class, 'Google_Service_ContainerAnalysis_BuildDefinition');
