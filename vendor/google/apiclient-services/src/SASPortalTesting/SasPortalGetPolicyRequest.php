<?php


namespace Google\Service\SASPortalTesting;

class SasPortalGetPolicyRequest extends \Google\Model
{
  
  public $resource;

  
  public function setResource($resource)
  {
    $this->resource = $resource;
  }
  
  public function getResource()
  {
    return $this->resource;
  }
}


class_alias(SasPortalGetPolicyRequest::class, 'Google_Service_SASPortalTesting_SasPortalGetPolicyRequest');
