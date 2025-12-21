<?php


namespace Google\Service\Compute;

class WireGroup extends \Google\Collection
{
  protected $collection_key = 'wires';
  
  public $adminEnabled;
  
  public $creationTimestamp;
  
  public $description;
  protected $endpointsType = WireGroupEndpoint::class;
  protected $endpointsDataType = 'map';
  
  public $id;
  
  public $kind;
  
  public $name;
  
  public $reconciling;
  
  public $selfLink;
  protected $topologyType = WireGroupTopology::class;
  protected $topologyDataType = '';
  protected $wirePropertiesType = WireProperties::class;
  protected $wirePropertiesDataType = '';
  protected $wiresType = Wire::class;
  protected $wiresDataType = 'array';

  
  public function setAdminEnabled($adminEnabled)
  {
    $this->adminEnabled = $adminEnabled;
  }
  
  public function getAdminEnabled()
  {
    return $this->adminEnabled;
  }
  
  public function setCreationTimestamp($creationTimestamp)
  {
    $this->creationTimestamp = $creationTimestamp;
  }
  
  public function getCreationTimestamp()
  {
    return $this->creationTimestamp;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setEndpoints($endpoints)
  {
    $this->endpoints = $endpoints;
  }
  
  public function getEndpoints()
  {
    return $this->endpoints;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setReconciling($reconciling)
  {
    $this->reconciling = $reconciling;
  }
  
  public function getReconciling()
  {
    return $this->reconciling;
  }
  
  public function setSelfLink($selfLink)
  {
    $this->selfLink = $selfLink;
  }
  
  public function getSelfLink()
  {
    return $this->selfLink;
  }
  
  public function setTopology(WireGroupTopology $topology)
  {
    $this->topology = $topology;
  }
  
  public function getTopology()
  {
    return $this->topology;
  }
  
  public function setWireProperties(WireProperties $wireProperties)
  {
    $this->wireProperties = $wireProperties;
  }
  
  public function getWireProperties()
  {
    return $this->wireProperties;
  }
  
  public function setWires($wires)
  {
    $this->wires = $wires;
  }
  
  public function getWires()
  {
    return $this->wires;
  }
}


class_alias(WireGroup::class, 'Google_Service_Compute_WireGroup');
