<?php


namespace Google\Service\ContainerAnalysis;

class ProvenanceBuilder extends \Google\Collection
{
  protected $collection_key = 'builderDependencies';
  protected $builderDependenciesType = ResourceDescriptor::class;
  protected $builderDependenciesDataType = 'array';
  
  public $id;
  
  public $version;

  
  public function setBuilderDependencies($builderDependencies)
  {
    $this->builderDependencies = $builderDependencies;
  }
  
  public function getBuilderDependencies()
  {
    return $this->builderDependencies;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setVersion($version)
  {
    $this->version = $version;
  }
  
  public function getVersion()
  {
    return $this->version;
  }
}


class_alias(ProvenanceBuilder::class, 'Google_Service_ContainerAnalysis_ProvenanceBuilder');
