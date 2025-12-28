<?php


namespace Google\Service\Books;

class Discoveryclusters extends \Google\Collection
{
  protected $collection_key = 'clusters';
  protected $clustersType = DiscoveryclustersClusters::class;
  protected $clustersDataType = 'array';
  
  public $kind;
  
  public $totalClusters;

  
  public function setClusters($clusters)
  {
    $this->clusters = $clusters;
  }
  
  public function getClusters()
  {
    return $this->clusters;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setTotalClusters($totalClusters)
  {
    $this->totalClusters = $totalClusters;
  }
  
  public function getTotalClusters()
  {
    return $this->totalClusters;
  }
}


class_alias(Discoveryclusters::class, 'Google_Service_Books_Discoveryclusters');
