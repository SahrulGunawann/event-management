<?php


namespace Google\Service\Compute;

class RoutersGetRoutePolicyResponse extends \Google\Model
{
  protected $resourceType = RoutePolicy::class;
  protected $resourceDataType = '';

  
  public function setResource(RoutePolicy $resource)
  {
    $this->resource = $resource;
  }
  
  public function getResource()
  {
    return $this->resource;
  }
}


class_alias(RoutersGetRoutePolicyResponse::class, 'Google_Service_Compute_RoutersGetRoutePolicyResponse');
