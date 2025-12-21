<?php


namespace Google\Service\DataprocMetastore;

class GoogleCloudMetastoreV1alphaMultiRegionMetadata extends \Google\Collection
{
  protected $collection_key = 'constituentRegions';
  
  public $constituentRegions;
  
  public $continent;
  
  public $witnessRegion;

  
  public function setConstituentRegions($constituentRegions)
  {
    $this->constituentRegions = $constituentRegions;
  }
  
  public function getConstituentRegions()
  {
    return $this->constituentRegions;
  }
  
  public function setContinent($continent)
  {
    $this->continent = $continent;
  }
  
  public function getContinent()
  {
    return $this->continent;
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


class_alias(GoogleCloudMetastoreV1alphaMultiRegionMetadata::class, 'Google_Service_DataprocMetastore_GoogleCloudMetastoreV1alphaMultiRegionMetadata');
