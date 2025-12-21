<?php


namespace Google\Service\CloudSearch;

class AppsDynamiteSharedRetentionSettings extends \Google\Model
{
  
  public $expiryTimestamp;
  
  public $state;

  
  public function setExpiryTimestamp($expiryTimestamp)
  {
    $this->expiryTimestamp = $expiryTimestamp;
  }
  
  public function getExpiryTimestamp()
  {
    return $this->expiryTimestamp;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
}


class_alias(AppsDynamiteSharedRetentionSettings::class, 'Google_Service_CloudSearch_AppsDynamiteSharedRetentionSettings');
