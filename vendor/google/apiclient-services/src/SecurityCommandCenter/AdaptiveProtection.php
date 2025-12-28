<?php


namespace Google\Service\SecurityCommandCenter;

class AdaptiveProtection extends \Google\Model
{
  
  public $confidence;

  public function setConfidence($confidence)
  {
    $this->confidence = $confidence;
  }
  public function getConfidence()
  {
    return $this->confidence;
  }
}


class_alias(AdaptiveProtection::class, 'Google_Service_SecurityCommandCenter_AdaptiveProtection');
