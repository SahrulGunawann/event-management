<?php


namespace Google\Service\DataprocMetastore;

class CustomRegionMetadata extends \Google\Collection
{
  protected $collection_key = 'requiredReadWriteRegions';
  
  public $optionalReadOnlyRegions;
  
  public $requiredReadWriteRegions;
  
  public $witnessRegion;

  
  public function setOptionalReadOnlyRegions($optionalReadOnlyRegions)
  {
    $this->optionalReadOnlyRegions = $optionalReadOnlyRegions;
  }
  
  public function getOptionalReadOnlyRegions()
  {
    return $this->optionalReadOnlyRegions;
  }
  
  public function setRequiredReadWriteRegions($requiredReadWriteRegions)
  {
    $this->requiredReadWriteRegions = $requiredReadWriteRegions;
  }
  
  public function getRequiredReadWriteRegions()
  {
    return $this->requiredReadWriteRegions;
  }
  
  public function setWitnessRegion($witnessRegion)
  {
    $this->witnessRegion = $witnessRegion;
  }
  
  public function getWitnessRegion()
  {
    return $this->witnessRegion;
  }
}


class_alias(CustomRegionMetadata::class, 'Google_Service_DataprocMetastore_CustomRegionMetadata');
