<?php


namespace Google\Service\CloudRun;

class GoogleCloudRunOpV2BinaryAuthorization extends \Google\Model
{
  
  public $breakglassJustification;
  
  public $useDefault;

  
  public function setBreakglassJustification($breakglassJustification)
  {
    $this->breakglassJustification = $breakglassJustification;
  }
  
  public function getBreakglassJustification()
  {
    return $this->breakglassJustification;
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


class_alias(GoogleCloudRunOpV2BinaryAuthorization::class, 'Google_Service_CloudRun_GoogleCloudRunOpV2BinaryAuthorization');
