<?php


namespace Google\Service\Eventarc;

class GoogleCloudEventarcV1PipelineRetryPolicy extends \Google\Model
{
  
  public $maxAttempts;
  
  public $maxRetryDelay;
  
  public $minRetryDelay;

  
  public function setMaxAttempts($maxAttempts)
  {
    $this->maxAttempts = $maxAttempts;
  }
  
  public function getMaxAttempts()
  {
    return $this->maxAttempts;
  }
  
  public function setMaxRetryDelay($maxRetryDelay)
  {
    $this->maxRetryDelay = $maxRetryDelay;
  }
  
  public function getMaxRetryDelay()
  {
    return $this->maxRetryDelay;
  }
  
  public function setMinRetryDelay($minRetryDelay)
  {
    $this->minRetryDelay = $minRetryDelay;
  }
  
  public function getMinRetryDelay()
  {
    return $this->minRetryDelay;
  }
}


class_alias(GoogleCloudEventarcV1PipelineRetryPolicy::class, 'Google_Service_Eventarc_GoogleCloudEventarcV1PipelineRetryPolicy');
