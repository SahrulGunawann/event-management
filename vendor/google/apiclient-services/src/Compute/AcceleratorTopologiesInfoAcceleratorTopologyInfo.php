<?php


namespace Google\Service\Compute;

class AcceleratorTopologiesInfoAcceleratorTopologyInfo extends \Google\Collection
{
  protected $collection_key = 'infoPerTopologyStates';
  
  public $acceleratorTopology;
  protected $infoPerTopologyStatesType = AcceleratorTopologiesInfoAcceleratorTopologyInfoInfoPerTopologyState::class;
  protected $infoPerTopologyStatesDataType = 'array';

  
  public function setAcceleratorTopology($acceleratorTopology)
  {
    $this->acceleratorTopology = $acceleratorTopology;
  }
  
  public function getAcceleratorTopology()
  {
    return $this->acceleratorTopology;
  }
  
  public function setInfoPerTopologyStates($infoPerTopologyStates)
  {
    $this->infoPerTopologyStates = $infoPerTopologyStates;
  }
  
  public function getInfoPerTopologyStates()
  {
    return $this->infoPerTopologyStates;
  }
}


class_alias(AcceleratorTopologiesInfoAcceleratorTopologyInfo::class, 'Google_Service_Compute_AcceleratorTopologiesInfoAcceleratorTopologyInfo');
