<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1EntityCompatibilityStatusCompatibility extends \Google\Model
{
  
  public $compatible;
  
  public $reason;

  
  public function setCompatible($compatible)
  {
    $this->compatible = $compatible;
  }
  
  public function getCompatible()
  {
    return $this->compatible;
  }
  
  public function setReason($reason)
  {
    $this->reason = $reason;
  }
  
  public function getReason()
  {
    return $this->reason;
  }
}


class_alias(GoogleCloudDataplexV1EntityCompatibilityStatusCompatibility::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1EntityCompatibilityStatusCompatibility');
