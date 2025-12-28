<?php


namespace Google\Service\Solar;

class LatLngBox extends \Google\Model
{
  protected $neType = LatLng::class;
  protected $neDataType = '';
  protected $swType = LatLng::class;
  protected $swDataType = '';

  
  public function setNe(LatLng $ne)
  {
    $this->ne = $ne;
  }
  
  public function getNe()
  {
    return $this->ne;
  }
  
  public function setSw(LatLng $sw)
  {
    $this->sw = $sw;
  }
  
  public function getSw()
  {
    return $this->sw;
  }
}


class_alias(LatLngBox::class, 'Google_Service_Solar_LatLngBox');
