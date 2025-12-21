<?php


namespace Google\Service\CloudRun;

class GoogleCloudRunV2BinaryAuthorization extends \Google\Model
{
  
  public $breakglassJustification;
  
  public $policy;
  
  public $useDefault;

  
  public function setBreakglassJustification($breakglassJustification)
  {
    $this->breakglassJustification = $breakglassJustification;
  }
  
  public function getBreakglassJustification()
  {
    return $this->breakglassJustification;
  }
  
  public function setPolicy($policy)
  {
    $this->policy = $policy;
  }
  
  public function getPolicy()
  {
    return $this->policy;
  }
  
  public function setUseDefault($useDefault)
  {
    $this->useDefault = $useDefault;
  }
  
  public function getUseDefault()
  {
    return $this->useDefault;
  }
}


class_alias(GoogleCloudRunV2BinaryAuthorization::class, 'Google_Service_CloudRun_GoogleCloudRunV2BinaryAuthorization');
