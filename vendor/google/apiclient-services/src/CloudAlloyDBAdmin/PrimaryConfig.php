<?php


namespace Google\Service\CloudAlloyDBAdmin;

class PrimaryConfig extends \Google\Collection
{
  protected $collection_key = 'secondaryClusterNames';
  
  public $secondaryClusterNames;

  
  public function setSecondaryClusterNames($secondaryClusterNames)
  {
    $this->secondaryClusterNames = $secondaryClusterNames;
  }
  
  public function getSecondaryClusterNames()
  {
    return $this->secondaryClusterNames;
  }
}


class_alias(PrimaryConfig::class, 'Google_Service_CloudAlloyDBAdmin_PrimaryConfig');
