<?php


namespace Google\Service\Baremetalsolution;

class ResizeVolumeRequest extends \Google\Model
{
  
  public $sizeGib;

  
  public function setSizeGib($sizeGib)
  {
    $this->sizeGib = $sizeGib;
  }
  
  public function getSizeGib()
  {
    return $this->sizeGib;
  }
}


class_alias(ResizeVolumeRequest::class, 'Google_Service_Baremetalsolution_ResizeVolumeRequest');
