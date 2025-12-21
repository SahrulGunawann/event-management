<?php


namespace Google\Service\SaaSServiceManagement;

class RolloutStats extends \Google\Collection
{
  protected $collection_key = 'operationsByState';
  protected $operationsByStateType = Aggregate::class;
  protected $operationsByStateDataType = 'array';

  
  public function setOperationsByState($operationsByState)
  {
    $this->operationsByState = $operationsByState;
  }
  
  public function getOperationsByState()
  {
    return $this->operationsByState;
  }
}


class_alias(RolloutStats::class, 'Google_Service_SaaSServiceManagement_RolloutStats');
