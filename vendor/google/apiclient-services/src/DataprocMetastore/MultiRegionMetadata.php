<?php


namespace Google\Service\DataprocMetastore;

class MultiRegionMetadata extends \Google\Collection
{
  protected $collection_key = 'constituentRegions';
  
  public $constituentRegions;

  
  public function setConstituentRegions($constituentRegions)
  {
    $this->constituentRegions = $constituentRegions;
  }
  
  public function getConstituentRegions()
  {
    return $this->constituentRegions;
  }
}


class_alias(MultiRegionMetadata::class, 'Google_Service_DataprocMetastore_MultiRegionMetadata');
