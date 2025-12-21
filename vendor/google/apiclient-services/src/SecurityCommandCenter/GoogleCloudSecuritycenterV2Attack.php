<?php


namespace Google\Service\SecurityCommandCenter;

class GoogleCloudSecuritycenterV2Attack extends \Google\Model
{
  
  public $classification;
  
  public $volumeBps;
  
  public $volumeBpsLong;
  
  public $volumePps;
  
  public $volumePpsLong;

  
  public function setClassification($classification)
  {
    $this->classification = $classification;
  }
  
  public function getClassification()
  {
    return $this->classification;
  }
  
  public function setVolumeBps($volumeBps)
  {
    $this->volumeBps = $volumeBps;
  }
  
  public function getVolumeBps()
  {
    return $this->volumeBps;
  }
  
  public function setVolumeBpsLong($volumeBpsLong)
  {
    $this->volumeBpsLong = $volumeBpsLong;
  }
  
  public function getVolumeBpsLong()
  {
    return $this->volumeBpsLong;
  }
  
  public function setVolumePps($volumePps)
  {
    $this->volumePps = $volumePps;
  }
  
  public function getVolumePps()
  {
    return $this->volumePps;
  }
  
  public function setVolumePpsLong($volumePpsLong)
  {
    $this->volumePpsLong = $volumePpsLong;
  }
  
  public function getVolumePpsLong()
  {
    return $this->volumePpsLong;
  }
}


class_alias(GoogleCloudSecuritycenterV2Attack::class, 'Google_Service_SecurityCommandCenter_GoogleCloudSecuritycenterV2Attack');
