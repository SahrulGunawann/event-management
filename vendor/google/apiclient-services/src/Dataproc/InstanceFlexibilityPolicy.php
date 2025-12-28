<?php


namespace Google\Service\Dataproc;

class InstanceFlexibilityPolicy extends \Google\Collection
{
  protected $collection_key = 'instanceSelectionResults';
  protected $instanceSelectionListType = InstanceSelection::class;
  protected $instanceSelectionListDataType = 'array';
  protected $instanceSelectionResultsType = InstanceSelectionResult::class;
  protected $instanceSelectionResultsDataType = 'array';
  protected $provisioningModelMixType = ProvisioningModelMix::class;
  protected $provisioningModelMixDataType = '';

  
  public function setInstanceSelectionList($instanceSelectionList)
  {
    $this->instanceSelectionList = $instanceSelectionList;
  }
  
  public function getInstanceSelectionList()
  {
    return $this->instanceSelectionList;
  }
  
  public function setInstanceSelectionResults($instanceSelectionResults)
  {
    $this->instanceSelectionResults = $instanceSelectionResults;
  }
  
  public function getInstanceSelectionResults()
  {
    return $this->instanceSelectionResults;
  }
  
  public function setProvisioningModelMix(ProvisioningModelMix $provisioningModelMix)
  {
    $this->provisioningModelMix = $provisioningModelMix;
  }
  
  public function getProvisioningModelMix()
  {
    return $this->provisioningModelMix;
  }
}


class_alias(InstanceFlexibilityPolicy::class, 'Google_Service_Dataproc_InstanceFlexibilityPolicy');
