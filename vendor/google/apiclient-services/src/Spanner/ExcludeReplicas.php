<?php


namespace Google\Service\Spanner;

class ExcludeReplicas extends \Google\Collection
{
  protected $collection_key = 'replicaSelections';
  protected $replicaSelectionsType = ReplicaSelection::class;
  protected $replicaSelectionsDataType = 'array';

  
  public function setReplicaSelections($replicaSelections)
  {
    $this->replicaSelections = $replicaSelections;
  }
  
  public function getReplicaSelections()
  {
    return $this->replicaSelections;
  }
}


class_alias(ExcludeReplicas::class, 'Google_Service_Spanner_ExcludeReplicas');
