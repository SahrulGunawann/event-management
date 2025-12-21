<?php


namespace Google\Service\Compute;

class Wire extends \Google\Collection
{
  protected $collection_key = 'endpoints';
  
  public $adminEnabled;
  protected $endpointsType = WireEndpoint::class;
  protected $endpointsDataType = 'array';
  
  public $label;
  protected $wirePropertiesType = WireProperties::class;
  protected $wirePropertiesDataType = '';

  
  public function setAdminEnabled($adminEnabled)
  {
    $this->adminEnabled = $adminEnabled;
  }
  
  public function getAdminEnabled()
  {
    return $this->adminEnabled;
  }
  
  public function setEndpoints($endpoints)
  {
    $this->endpoints = $endpoints;
  }
  
  public function getEndpoints()
  {
    return $this->endpoints;
  }
  
  public function setLabel($label)
  {
    $this->label = $label;
  }
  
  public function getLabel()
  {
    return $this->label;
  }
  
  public function setWireProperties(WireProperties $wireProperties)
  {
    $this->wireProperties = $wireProperties;
  }
  
  public function getWireProperties()
  {
    return $this->wireProperties;
  }
}


class_alias(Wire::class, 'Google_Service_Compute_Wire');
