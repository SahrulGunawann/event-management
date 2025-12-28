<?php


namespace Google\Service\Compute;

class UrlMapsValidateRequest extends \Google\Collection
{
  protected $collection_key = 'loadBalancingSchemes';
  
  public $loadBalancingSchemes;
  protected $resourceType = UrlMap::class;
  protected $resourceDataType = '';

  
  public function setLoadBalancingSchemes($loadBalancingSchemes)
  {
    $this->loadBalancingSchemes = $loadBalancingSchemes;
  }
  
  public function getLoadBalancingSchemes()
  {
    return $this->loadBalancingSchemes;
  }
  
  public function setResource(UrlMap $resource)
  {
    $this->resource = $resource;
  }
  
  public function getResource()
  {
    return $this->resource;
  }
}


class_alias(UrlMapsValidateRequest::class, 'Google_Service_Compute_UrlMapsValidateRequest');
