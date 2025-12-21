<?php


namespace Google\Service\MyBusinessLodging;

class LivingArea extends \Google\Model
{
  protected $accessibilityType = LivingAreaAccessibility::class;
  protected $accessibilityDataType = '';
  protected $eatingType = LivingAreaEating::class;
  protected $eatingDataType = '';
  protected $featuresType = LivingAreaFeatures::class;
  protected $featuresDataType = '';
  protected $layoutType = LivingAreaLayout::class;
  protected $layoutDataType = '';
  protected $sleepingType = LivingAreaSleeping::class;
  protected $sleepingDataType = '';

  
  public function setAccessibility(LivingAreaAccessibility $accessibility)
  {
    $this->accessibility = $accessibility;
  }
  
  public function getAccessibility()
  {
    return $this->accessibility;
  }
  
  public function setEating(LivingAreaEating $eating)
  {
    $this->eating = $eating;
  }
  
  public function getEating()
  {
    return $this->eating;
  }
  
  public function setFeatures(LivingAreaFeatures $features)
  {
    $this->features = $features;
  }
  
  public function getFeatures()
  {
    return $this->features;
  }
  
  public function setLayout(LivingAreaLayout $layout)
  {
    $this->layout = $layout;
  }
  
  public function getLayout()
  {
    return $this->layout;
  }
  
  public function setSleeping(LivingAreaSleeping $sleeping)
  {
    $this->sleeping = $sleeping;
  }
  
  public function getSleeping()
  {
    return $this->sleeping;
  }
}


class_alias(LivingArea::class, 'Google_Service_MyBusinessLodging_LivingArea');
