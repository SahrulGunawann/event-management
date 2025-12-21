<?php


namespace Google\Service\AnalyticsHub;

class BigQueryDatasetSource extends \Google\Collection
{
  protected $collection_key = 'selectedResources';
  
  public $dataset;
  protected $effectiveReplicasType = Replica::class;
  protected $effectiveReplicasDataType = 'array';
  
  public $replicaLocations;
  protected $restrictedExportPolicyType = RestrictedExportPolicy::class;
  protected $restrictedExportPolicyDataType = '';
  protected $selectedResourcesType = SelectedResource::class;
  protected $selectedResourcesDataType = 'array';

  
  public function setDataset($dataset)
  {
    $this->dataset = $dataset;
  }
  
  public function getDataset()
  {
    return $this->dataset;
  }
  
  public function setEffectiveReplicas($effectiveReplicas)
  {
    $this->effectiveReplicas = $effectiveReplicas;
  }
  
  public function getEffectiveReplicas()
  {
    return $this->effectiveReplicas;
  }
  
  public function setReplicaLocations($replicaLocations)
  {
    $this->replicaLocations = $replicaLocations;
  }
  
  public function getReplicaLocations()
  {
    return $this->replicaLocations;
  }
  
  public function setRestrictedExportPolicy(RestrictedExportPolicy $restrictedExportPolicy)
  {
    $this->restrictedExportPolicy = $restrictedExportPolicy;
  }
  
  public function getRestrictedExportPolicy()
  {
    return $this->restrictedExportPolicy;
  }
  
  public function setSelectedResources($selectedResources)
  {
    $this->selectedResources = $selectedResources;
  }
  
  public function getSelectedResources()
  {
    return $this->selectedResources;
  }
}


class_alias(BigQueryDatasetSource::class, 'Google_Service_AnalyticsHub_BigQueryDatasetSource');
