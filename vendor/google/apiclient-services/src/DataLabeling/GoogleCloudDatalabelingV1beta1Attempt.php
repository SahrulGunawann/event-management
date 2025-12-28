<?php


namespace Google\Service\DataLabeling;

class GoogleCloudDatalabelingV1beta1Attempt extends \Google\Collection
{
  protected $collection_key = 'partialFailures';
  
  public $attemptTime;
  protected $partialFailuresType = GoogleRpcStatus::class;
  protected $partialFailuresDataType = 'array';

  
  public function setAttemptTime($attemptTime)
  {
    $this->attemptTime = $attemptTime;
  }
  
  public function getAttemptTime()
  {
    return $this->attemptTime;
  }
  
  public function setPartialFailures($partialFailures)
  {
    $this->partialFailures = $partialFailures;
  }
  
  public function getPartialFailures()
  {
    return $this->partialFailures;
  }
}


class_alias(GoogleCloudDatalabelingV1beta1Attempt::class, 'Google_Service_DataLabeling_GoogleCloudDatalabelingV1beta1Attempt');
