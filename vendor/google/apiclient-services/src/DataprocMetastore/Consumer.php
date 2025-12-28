<?php


namespace Google\Service\DataprocMetastore;

class Consumer extends \Google\Model
{
  
  public $endpointLocation;
  
  public $endpointUri;
  
  public $subnetwork;

  
  public function setEndpointLocation($endpointLocation)
  {
    $this->endpointLocation = $endpointLocation;
  }
  
  public function getEndpointLocation()
  {
    return $this->endpointLocation;
  }
  
  public function setEndpointUri($endpointUri)
  {
    $this->endpointUri = $endpointUri;
  }
  
  public function getEndpointUri()
  {
    return $this->endpointUri;
  }
  
  public function setSubnetwork($subnetwork)
  {
    $this->subnetwork = $subnetwork;
  }
  
  public function getSubnetwork()
  {
    return $this->subnetwork;
  }
}


class_alias(Consumer::class, 'Google_Service_DataprocMetastore_Consumer');
