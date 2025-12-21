<?php


namespace Google\Service\Bigquery;

class ClusteringMetrics extends \Google\Collection
{
  protected $collection_key = 'clusters';
  protected $clustersType = Cluster::class;
  protected $clustersDataType = 'array';
  
  public $daviesBouldinIndex;
  
  public $meanSquaredDistance;

  
  public function setClusters($clusters)
  {
    $this->clusters = $clusters;
  }
  
  public function getClusters()
  {
    return $this->clusters;
  }
  public function setDaviesBouldinIndex($daviesBouldinIndex)
  {
    $this->daviesBouldinIndex = $daviesBouldinIndex;
  }
  public function getDaviesBouldinIndex()
  {
    return $this->daviesBouldinIndex;
  }
  public function setMeanSquaredDistance($meanSquaredDistance)
  {
    $this->meanSquaredDistance = $meanSquaredDistance;
  }
  public function getMeanSquaredDistance()
  {
    return $this->meanSquaredDistance;
  }
}


class_alias(ClusteringMetrics::class, 'Google_Service_Bigquery_ClusteringMetrics');
