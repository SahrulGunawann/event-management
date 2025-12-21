<?php


namespace Google\Service\ToolResults;

class ListScreenshotClustersResponse extends \Google\Collection
{
  protected $collection_key = 'clusters';
  protected $clustersType = ScreenshotCluster::class;
  protected $clustersDataType = 'array';

  
  public function setClusters($clusters)
  {
    $this->clusters = $clusters;
  }
  
  public function getClusters()
  {
    return $this->clusters;
  }
}


class_alias(ListScreenshotClustersResponse::class, 'Google_Service_ToolResults_ListScreenshotClustersResponse');
