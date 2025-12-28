<?php


namespace Google\Service\Eventarc;

class RetryPolicy extends \Google\Model
{
  
  public $maxAttempts;

  
  public function setMaxAttempts($maxAttempts)
  {
    $this->maxAttempts = $maxAttempts;
  }
  
  public function getMaxAttempts()
  {
    return $this->maxAttempts;
  }
}


class_alias(RetryPolicy::class, 'Google_Service_Eventarc_RetryPolicy');
