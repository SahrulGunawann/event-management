<?php


namespace Google\Service\Compute;

class SourceInstanceParams extends \Google\Collection
{
  protected $collection_key = 'diskConfigs';
  protected $diskConfigsType = DiskInstantiationConfig::class;
  protected $diskConfigsDataType = 'array';

  
  public function setDiskConfigs($diskConfigs)
  {
    $this->diskConfigs = $diskConfigs;
  }
  
  public function getDiskConfigs()
  {
    return $this->diskConfigs;
  }
}


class_alias(SourceInstanceParams::class, 'Google_Service_Compute_SourceInstanceParams');
