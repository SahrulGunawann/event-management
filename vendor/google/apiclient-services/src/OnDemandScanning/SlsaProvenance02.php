<?php


namespace Google\Service\OnDemandScanning;

class SlsaProvenance02 extends \Google\Collection
{
  protected $collection_key = 'materials';
  
  public $buildConfig;
  
  public $buildType;
  protected $builderType = GrafeasV1SlsaProvenance02SlsaBuilder::class;
  protected $builderDataType = '';
  protected $invocationType = GrafeasV1SlsaProvenance02SlsaInvocation::class;
  protected $invocationDataType = '';
  protected $materialsType = GrafeasV1SlsaProvenance02SlsaMaterial::class;
  protected $materialsDataType = 'array';
  protected $metadataType = GrafeasV1SlsaProvenance02SlsaMetadata::class;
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
  
  public function setBuilder(GrafeasV1SlsaProvenance02SlsaBuilder $builder)
  {
    $this->builder = $builder;
  }
  
  public function getBuilder()
  {
    return $this->builder;
  }
  
  public function setInvocation(GrafeasV1SlsaProvenance02SlsaInvocation $invocation)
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
  
  public function setMetadata(GrafeasV1SlsaProvenance02SlsaMetadata $metadata)
  {
    $this->metadata = $metadata;
  }
  
  public function getMetadata()
  {
    return $this->metadata;
  }
}


class_alias(SlsaProvenance02::class, 'Google_Service_OnDemandScanning_SlsaProvenance02');
