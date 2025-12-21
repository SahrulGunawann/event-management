<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1TriggerOneTime extends \Google\Model
{
  
  public $ttlAfterScanCompletion;

  
  public function setTtlAfterScanCompletion($ttlAfterScanCompletion)
  {
    $this->ttlAfterScanCompletion = $ttlAfterScanCompletion;
  }
  
  public function getTtlAfterScanCompletion()
  {
    return $this->ttlAfterScanCompletion;
  }
}


class_alias(GoogleCloudDataplexV1TriggerOneTime::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1TriggerOneTime');
