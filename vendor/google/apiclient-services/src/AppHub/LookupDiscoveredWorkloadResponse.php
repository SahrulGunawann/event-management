<?php


namespace Google\Service\AppHub;

class LookupDiscoveredWorkloadResponse extends \Google\Model
{
  protected $discoveredWorkloadType = DiscoveredWorkload::class;
  protected $discoveredWorkloadDataType = '';

  
  public function setDiscoveredWorkload(DiscoveredWorkload $discoveredWorkload)
  {
    $this->discoveredWorkload = $discoveredWorkload;
  }
  
  public function getDiscoveredWorkload()
  {
    return $this->discoveredWorkload;
  }
}


class_alias(LookupDiscoveredWorkloadResponse::class, 'Google_Service_AppHub_LookupDiscoveredWorkloadResponse');
