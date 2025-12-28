<?php


namespace Google\Service\Compute;

class WireGroupTopology extends \Google\Collection
{
  protected $collection_key = 'endpoints';
  protected $endpointsType = WireGroupTopologyEndpoint::class;
  protected $endpointsDataType = 'array';

  
  public function setEndpoints($endpoints)
  {
    $this->endpoints = $endpoints;
  }
  
  public function getEndpoints()
  {
    return $this->endpoints;
  }
}


class_alias(WireGroupTopology::class, 'Google_Service_Compute_WireGroupTopology');
