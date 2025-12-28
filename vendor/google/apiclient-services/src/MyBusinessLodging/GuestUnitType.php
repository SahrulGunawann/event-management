<?php


namespace Google\Service\MyBusinessLodging;

class GuestUnitType extends \Google\Collection
{
  protected $collection_key = 'codes';
  
  public $codes;
  protected $featuresType = GuestUnitFeatures::class;
  protected $featuresDataType = '';
  
  public $label;

  
  public function setCodes($codes)
  {
    $this->codes = $codes;
  }
  
  public function getCodes()
  {
    return $this->codes;
  }
  
  public function setFeatures(GuestUnitFeatures $features)
  {
    $this->features = $features;
  }
  
  public function getFeatures()
  {
    return $this->features;
  }
  
  public function setLabel($label)
  {
    $this->label = $label;
  }
  
  public function getLabel()
  {
    return $this->label;
  }
}


class_alias(GuestUnitType::class, 'Google_Service_MyBusinessLodging_GuestUnitType');
