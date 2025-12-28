<?php


namespace Google\Service\Datastream;

class CustomizationRule extends \Google\Model
{
  protected $bigqueryClusteringType = BigQueryClustering::class;
  protected $bigqueryClusteringDataType = '';
  protected $bigqueryPartitioningType = BigQueryPartitioning::class;
  protected $bigqueryPartitioningDataType = '';

  
  public function setBigqueryClustering(BigQueryClustering $bigqueryClustering)
  {
    $this->bigqueryClustering = $bigqueryClustering;
  }
  
  public function getBigqueryClustering()
  {
    return $this->bigqueryClustering;
  }
  
  public function setBigqueryPartitioning(BigQueryPartitioning $bigqueryPartitioning)
  {
    $this->bigqueryPartitioning = $bigqueryPartitioning;
  }
  
  public function getBigqueryPartitioning()
  {
    return $this->bigqueryPartitioning;
  }
}


class_alias(CustomizationRule::class, 'Google_Service_Datastream_CustomizationRule');
