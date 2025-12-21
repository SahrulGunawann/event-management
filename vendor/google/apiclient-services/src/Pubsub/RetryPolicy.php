<?php


namespace Google\Service\Pubsub;

class RetryPolicy extends \Google\Model
{
  
  public $maximumBackoff;
  
  public $minimumBackoff;

  
  public function setMaximumBackoff($maximumBackoff)
  {
    $this->maximumBackoff = $maximumBackoff;
  }
  
  public function getMaximumBackoff()
  {
    return $this->maximumBackoff;
  }
  
  public function setMinimumBackoff($minimumBackoff)
  {
    $this->minimumBackoff = $minimumBackoff;
  }
  
  public function getMinimumBackoff()
  {
    return $this->minimumBackoff;
  }
}


class_alias(RetryPolicy::class, 'Google_Service_Pubsub_RetryPolicy');
