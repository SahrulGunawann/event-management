<?php


namespace Google\Service\SecurityCommandCenter;

class GoogleCloudSecuritycenterV2AdaptiveProtection extends \Google\Model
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


class_alias(GoogleCloudSecuritycenterV2AdaptiveProtection::class, 'Google_Service_SecurityCommandCenter_GoogleCloudSecuritycenterV2AdaptiveProtection');
