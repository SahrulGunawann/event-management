<?php


namespace Google\Service\Compute;

class RegionUrlMapsValidateRequest extends \Google\Model
{
  protected $resourceType = UrlMap::class;
  protected $resourceDataType = '';

  
  public function setResource(UrlMap $resource)
  {
    $this->resource = $resource;
  }
  
  public function getResource()
  {
    return $this->resource;
  }
}


class_alias(RegionUrlMapsValidateRequest::class, 'Google_Service_Compute_RegionUrlMapsValidateRequest');
