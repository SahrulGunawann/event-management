<?php


namespace Google\Service\CloudFunctions;

class FailurePolicy extends \Google\Model
{
  protected $retryType = Retry::class;
  protected $retryDataType = '';

  
  public function setRetry(Retry $retry)
  {
    $this->retry = $retry;
  }
  
  public function getRetry()
  {
    return $this->retry;
  }
}


class_alias(FailurePolicy::class, 'Google_Service_CloudFunctions_FailurePolicy');
