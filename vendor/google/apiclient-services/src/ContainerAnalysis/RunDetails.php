<?php


namespace Google\Service\ContainerAnalysis;

class RunDetails extends \Google\Collection
{
  protected $collection_key = 'byproducts';
  protected $builderType = ProvenanceBuilder::class;
  protected $builderDataType = '';
  protected $byproductsType = ResourceDescriptor::class;
  protected $byproductsDataType = 'array';
  protected $metadataType = BuildMetadata::class;
  protected $metadataDataType = '';

  
  public function setBuilder(ProvenanceBuilder $builder)
  {
    $this->builder = $builder;
  }
  
  public function getBuilder()
  {
    return $this->builder;
  }
  
  public function setByproducts($byproducts)
  {
    $this->byproducts = $byproducts;
  }
  
  public function getByproducts()
  {
    return $this->byproducts;
  }
  
  public function setMetadata(BuildMetadata $metadata)
  {
    $this->metadata = $metadata;
  }
  
  public function getMetadata()
  {
    return $this->metadata;
  }
}


class_alias(RunDetails::class, 'Google_Service_ContainerAnalysis_RunDetails');
