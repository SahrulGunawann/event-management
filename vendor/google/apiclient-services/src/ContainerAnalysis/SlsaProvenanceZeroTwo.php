<?php


namespace Google\Service\ContainerAnalysis;

class SlsaProvenanceZeroTwo extends \Google\Collection
{
  protected $collection_key = 'materials';
  
  public $buildConfig;
  
  public $buildType;
  protected $builderType = GrafeasV1SlsaProvenanceZeroTwoSlsaBuilder::class;
  protected $builderDataType = '';
  protected $invocationType = GrafeasV1SlsaProvenanceZeroTwoSlsaInvocation::class;
  protected $invocationDataType = '';
  protected $materialsType = GrafeasV1SlsaProvenanceZeroTwoSlsaMaterial::class;
  protected $materialsDataType = 'array';
  protected $metadataType = GrafeasV1SlsaProvenanceZeroTwoSlsaMetadata::class;
  protected $metadataDataType = '';

  
  public function setBuildConfig($buildConfig)
  {
    $this->buildConfig = $buildConfig;
  }
  
  public function getBuildConfig()
  {
    return $this->buildConfig;
  }
  
  public function setBuildType($buildType)
  {
    $this->buildType = $buildType;
  }
  
  public function getBuildType()
  {
    return $this->buildType;
  }
  
  public function setBuilder(GrafeasV1SlsaProvenanceZeroTwoSlsaBuilder $builder)
  {
    $this->builder = $builder;
  }
  
  public function getBuilder()
  {
    return $this->builder;
  }
  
  public function setInvocation(GrafeasV1SlsaProvenanceZeroTwoSlsaInvocation $invocation)
  {
    $this->invocation = $invocation;
  }
  
  public function getInvocation()
  {
    return $this->invocation;
  }
  
  public function setMaterials($materials)
  {
    $this->materials = $materials;
  }
  
  public function getMaterials()
  {
    return $this->materials;
  }
  
  public function setMetadata(GrafeasV1SlsaProvenanceZeroTwoSlsaMetadata $metadata)
  {
    $this->metadata = $metadata;
  }
  
  public function getMetadata()
  {
    return $this->metadata;
  }
}


class_alias(SlsaProvenanceZeroTwo::class, 'Google_Service_ContainerAnalysis_SlsaProvenanceZeroTwo');
