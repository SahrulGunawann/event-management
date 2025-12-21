<?php


namespace Google\Service\PubsubLite;

class Capacity extends \Google\Model
{
  
  public $publishMibPerSec;
  
  public $subscribeMibPerSec;

  
  public function setPublishMibPerSec($publishMibPerSec)
  {
    $this->publishMibPerSec = $publishMibPerSec;
  }
  
  public function getPublishMibPerSec()
  {
    return $this->publishMibPerSec;
  }
  
  public function setSubscribeMibPerSec($subscribeMibPerSec)
  {
    $this->subscribeMibPerSec = $subscribeMibPerSec;
  }
  
  public function getSubscribeMibPerSec()
  {
    return $this->subscribeMibPerSec;
  }
}


class_alias(Capacity::class, 'Google_Service_PubsubLite_Capacity');
