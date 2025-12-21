<?php


namespace Google\Service\ServiceDirectory;

class ResolveServiceRequest extends \Google\Model
{
  
  public $endpointFilter;
  
  public $maxEndpoints;

  
  public function setEndpointFilter($endpointFilter)
  {
    $this->endpointFilter = $endpointFilter;
  }
  
  public function getEndpointFilter()
  {
    return $this->endpointFilter;
  }
  
  public function setMaxEndpoints($maxEndpoints)
  {
    $this->maxEndpoints = $maxEndpoints;
  }
  
  public function getMaxEndpoints()
  {
    return $this->maxEndpoints;
  }
}


class_alias(ResolveServiceRequest::class, 'Google_Service_ServiceDirectory_ResolveServiceRequest');
