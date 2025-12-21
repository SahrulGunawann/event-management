<?php


namespace Google\Service\Vision;

class GoogleCloudVisionV1p3beta1LocationInfo extends \Google\Model
{
  protected $latLngType = LatLng::class;
  protected $latLngDataType = '';

  
  public function setLatLng(LatLng $latLng)
  {
    $this->latLng = $latLng;
  }
  
  public function getLatLng()
  {
    return $this->latLng;
  }
}


class_alias(GoogleCloudVisionV1p3beta1LocationInfo::class, 'Google_Service_Vision_GoogleCloudVisionV1p3beta1LocationInfo');
