<?php


namespace Google\Service\VMMigrationService;

class OSDescription extends \Google\Model
{
  
  public $offer;
  
  public $plan;
  
  public $publisher;
  
  public $type;

  
  public function setOffer($offer)
  {
    $this->offer = $offer;
  }
  
  public function getOffer()
  {
    return $this->offer;
  }
  
  public function setPlan($plan)
  {
    $this->plan = $plan;
  }
  
  public function getPlan()
  {
    return $this->plan;
  }
  
  public function setPublisher($publisher)
  {
    $this->publisher = $publisher;
  }
  
  public function getPublisher()
  {
    return $this->publisher;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(OSDescription::class, 'Google_Service_VMMigrationService_OSDescription');
