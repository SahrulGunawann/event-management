<?php


namespace Google\Service\FirebaseAppDistribution;

class GoogleLongrunningWaitOperationRequest extends \Google\Model
{
  
  public $timeout;

  
  public function setTimeout($timeout)
  {
    $this->timeout = $timeout;
  }
  
  public function getTimeout()
  {
    return $this->timeout;
  }
}


class_alias(GoogleLongrunningWaitOperationRequest::class, 'Google_Service_FirebaseAppDistribution_GoogleLongrunningWaitOperationRequest');
