<?php


namespace Google\Service\ContainerAnalysis;

class Package extends \Google\Collection
{
  protected $collection_key = 'distribution';
  protected $distributionType = Distribution::class;
  protected $distributionDataType = 'array';
  public $name;

  
  public function setDistribution($distribution)
  {
    $this->distribution = $distribution;
  }
  
  public function getDistribution()
  {
    return $this->distribution;
  }
  public function setName($name)
  {
    $this->name = $name;
  }
  public function getName()
  {
    return $this->name;
  }
}


class_alias(Package::class, 'Google_Service_ContainerAnalysis_Package');
