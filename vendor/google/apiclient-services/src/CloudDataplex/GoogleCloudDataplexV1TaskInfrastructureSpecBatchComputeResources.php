<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1TaskInfrastructureSpecBatchComputeResources extends \Google\Model
{
  
  public $executorsCount;
  
  public $maxExecutorsCount;

  
  public function setExecutorsCount($executorsCount)
  {
    $this->executorsCount = $executorsCount;
  }
  
  public function getExecutorsCount()
  {
    return $this->executorsCount;
  }
  
  public function setMaxExecutorsCount($maxExecutorsCount)
  {
    $this->maxExecutorsCount = $maxExecutorsCount;
  }
  
  public function getMaxExecutorsCount()
  {
    return $this->maxExecutorsCount;
  }
}


class_alias(GoogleCloudDataplexV1TaskInfrastructureSpecBatchComputeResources::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1TaskInfrastructureSpecBatchComputeResources');
