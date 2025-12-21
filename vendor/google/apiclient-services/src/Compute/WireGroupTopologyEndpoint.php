<?php


namespace Google\Service\Compute;

class WireGroupTopologyEndpoint extends \Google\Model
{
  
  public $city;
  
  public $label;

  
  public function setCity($city)
  {
    $this->city = $city;
  }
  
  public function getCity()
  {
    return $this->city;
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


class_alias(WireGroupTopologyEndpoint::class, 'Google_Service_Compute_WireGroupTopologyEndpoint');
