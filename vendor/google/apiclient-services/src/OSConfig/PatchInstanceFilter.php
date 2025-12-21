<?php


namespace Google\Service\OSConfig;

class PatchInstanceFilter extends \Google\Collection
{
  protected $collection_key = 'zones';
  
  public $all;
  protected $groupLabelsType = PatchInstanceFilterGroupLabel::class;
  protected $groupLabelsDataType = 'array';
  
  public $instanceNamePrefixes;
  
  public $instances;
  
  public $zones;

  
  public function setAll($all)
  {
    $this->all = $all;
  }
  
  public function getAll()
  {
    return $this->all;
  }
  
  public function setGroupLabels($groupLabels)
  {
    $this->groupLabels = $groupLabels;
  }
  
  public function getGroupLabels()
  {
    return $this->groupLabels;
  }
  
  public function setInstanceNamePrefixes($instanceNamePrefixes)
  {
    $this->instanceNamePrefixes = $instanceNamePrefixes;
  }
  
  public function getInstanceNamePrefixes()
  {
    return $this->instanceNamePrefixes;
  }
  
  public function setInstances($instances)
  {
    $this->instances = $instances;
  }
  
  public function getInstances()
  {
    return $this->instances;
  }
  
  public function setZones($zones)
  {
    $this->zones = $zones;
  }
  
  public function getZones()
  {
    return $this->zones;
  }
}


class_alias(PatchInstanceFilter::class, 'Google_Service_OSConfig_PatchInstanceFilter');
