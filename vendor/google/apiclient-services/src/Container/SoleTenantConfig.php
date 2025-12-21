<?php


namespace Google\Service\Container;

class SoleTenantConfig extends \Google\Collection
{
  protected $collection_key = 'nodeAffinities';
  
  public $minNodeCpus;
  protected $nodeAffinitiesType = NodeAffinity::class;
  protected $nodeAffinitiesDataType = 'array';

  
  public function setMinNodeCpus($minNodeCpus)
  {
    $this->minNodeCpus = $minNodeCpus;
  }
  
  public function getMinNodeCpus()
  {
    return $this->minNodeCpus;
  }
  
  public function setNodeAffinities($nodeAffinities)
  {
    $this->nodeAffinities = $nodeAffinities;
  }
  
  public function getNodeAffinities()
  {
    return $this->nodeAffinities;
  }
}


class_alias(SoleTenantConfig::class, 'Google_Service_Container_SoleTenantConfig');
