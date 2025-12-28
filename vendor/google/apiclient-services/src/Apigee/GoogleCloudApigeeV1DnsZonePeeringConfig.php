<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1DnsZonePeeringConfig extends \Google\Model
{
  
  public $targetNetworkId;
  
  public $targetProjectId;

  
  public function setTargetNetworkId($targetNetworkId)
  {
    $this->targetNetworkId = $targetNetworkId;
  }
  
  public function getTargetNetworkId()
  {
    return $this->targetNetworkId;
  }
  
  public function setTargetProjectId($targetProjectId)
  {
    $this->targetProjectId = $targetProjectId;
  }
  
  public function getTargetProjectId()
  {
    return $this->targetProjectId;
  }
}


class_alias(GoogleCloudApigeeV1DnsZonePeeringConfig::class, 'Google_Service_Apigee_GoogleCloudApigeeV1DnsZonePeeringConfig');
