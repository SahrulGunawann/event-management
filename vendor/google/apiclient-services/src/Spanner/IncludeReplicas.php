<?php


namespace Google\Service\Spanner;

class IncludeReplicas extends \Google\Collection
{
  protected $collection_key = 'replicaSelections';
  
  public $autoFailoverDisabled;
  protected $replicaSelectionsType = ReplicaSelection::class;
  protected $replicaSelectionsDataType = 'array';

  
  public function setAutoFailoverDisabled($autoFailoverDisabled)
  {
    $this->autoFailoverDisabled = $autoFailoverDisabled;
  }
  
  public function getAutoFailoverDisabled()
  {
    return $this->autoFailoverDisabled;
  }
  
  public function setReplicaSelections($replicaSelections)
  {
    $this->replicaSelections = $replicaSelections;
  }
  
  public function getReplicaSelections()
  {
    return $this->replicaSelections;
  }
}


class_alias(IncludeReplicas::class, 'Google_Service_Spanner_IncludeReplicas');
