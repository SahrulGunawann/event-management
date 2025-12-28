<?php


namespace Google\Service\NetworkManagement;

class LatencyDistribution extends \Google\Collection
{
  protected $collection_key = 'latencyPercentiles';
  protected $latencyPercentilesType = LatencyPercentile::class;
  protected $latencyPercentilesDataType = 'array';

  
  public function setLatencyPercentiles($latencyPercentiles)
  {
    $this->latencyPercentiles = $latencyPercentiles;
  }
  
  public function getLatencyPercentiles()
  {
    return $this->latencyPercentiles;
  }
}


class_alias(LatencyDistribution::class, 'Google_Service_NetworkManagement_LatencyDistribution');
