<?php


namespace Google\Service\Container;

class ListClustersResponse extends \Google\Collection
{
  protected $collection_key = 'missingZones';
  protected $clustersType = Cluster::class;
  protected $clustersDataType = 'array';
  
  public $missingZones;

  
  public function setClusters($clusters)
  {
    $this->clusters = $clusters;
  }
  
  public function getClusters()
  {
    return $this->clusters;
  }
  
  public function setMissingZones($missingZones)
  {
    $this->missingZones = $missingZones;
  }
  
  public function getMissingZones()
  {
    return $this->missingZones;
  }
}


class_alias(ListClustersResponse::class, 'Google_Service_Container_ListClustersResponse');
