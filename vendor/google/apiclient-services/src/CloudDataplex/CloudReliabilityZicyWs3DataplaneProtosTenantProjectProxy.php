<?php


namespace Google\Service\CloudDataplex;

class CloudReliabilityZicyWs3DataplaneProtosTenantProjectProxy extends \Google\Collection
{
  protected $collection_key = 'projectNumbers';
  
  public $projectNumbers;

  
  public function setProjectNumbers($projectNumbers)
  {
    $this->projectNumbers = $projectNumbers;
  }
  
  public function getProjectNumbers()
  {
    return $this->projectNumbers;
  }
}


class_alias(CloudReliabilityZicyWs3DataplaneProtosTenantProjectProxy::class, 'Google_Service_CloudDataplex_CloudReliabilityZicyWs3DataplaneProtosTenantProjectProxy');
