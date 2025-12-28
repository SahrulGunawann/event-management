<?php


namespace Google\Service\CloudSearch;

class ScoringConfig extends \Google\Model
{
  
  public $disableFreshness;
  
  public $disablePersonalization;

  
  public function setDisableFreshness($disableFreshness)
  {
    $this->disableFreshness = $disableFreshness;
  }
  
  public function getDisableFreshness()
  {
    return $this->disableFreshness;
  }
  
  public function setDisablePersonalization($disablePersonalization)
  {
    $this->disablePersonalization = $disablePersonalization;
  }
  
  public function getDisablePersonalization()
  {
    return $this->disablePersonalization;
  }
}


class_alias(ScoringConfig::class, 'Google_Service_CloudSearch_ScoringConfig');
