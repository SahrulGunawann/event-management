<?php


namespace Google\Service\Container;

class DisruptionEvent extends \Google\Collection
{
  
  public const DISRUPTION_TYPE_DISRUPTION_TYPE_UNSPECIFIED = 'DISRUPTION_TYPE_UNSPECIFIED';
  
  public const DISRUPTION_TYPE_POD_NOT_ENOUGH_PDB = 'POD_NOT_ENOUGH_PDB';
  
  public const DISRUPTION_TYPE_POD_PDB_VIOLATION = 'POD_PDB_VIOLATION';
  protected $collection_key = 'pdbBlockedPod';
  
  public $disruptionType;
  
  public $pdbBlockedNode;
  protected $pdbBlockedPodType = PdbBlockedPod::class;
  protected $pdbBlockedPodDataType = 'array';
  
  public $pdbViolationTimeout;

  
  public function setDisruptionType($disruptionType)
  {
    $this->disruptionType = $disruptionType;
  }
  
  public function getDisruptionType()
  {
    return $this->disruptionType;
  }
  
  public function setPdbBlockedNode($pdbBlockedNode)
  {
    $this->pdbBlockedNode = $pdbBlockedNode;
  }
  
  public function getPdbBlockedNode()
  {
    return $this->pdbBlockedNode;
  }
  
  public function setPdbBlockedPod($pdbBlockedPod)
  {
    $this->pdbBlockedPod = $pdbBlockedPod;
  }
  
  public function getPdbBlockedPod()
  {
    return $this->pdbBlockedPod;
  }
  
  public function setPdbViolationTimeout($pdbViolationTimeout)
  {
    $this->pdbViolationTimeout = $pdbViolationTimeout;
  }
  
  public function getPdbViolationTimeout()
  {
    return $this->pdbViolationTimeout;
  }
}


class_alias(DisruptionEvent::class, 'Google_Service_Container_DisruptionEvent');
