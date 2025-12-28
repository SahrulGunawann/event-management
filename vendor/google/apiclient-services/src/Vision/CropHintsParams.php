<?php


namespace Google\Service\Vision;

class CropHintsParams extends \Google\Collection
{
  protected $collection_key = 'aspectRatios';
  
  public $aspectRatios;

  
  public function setAspectRatios($aspectRatios)
  {
    $this->aspectRatios = $aspectRatios;
  }
  
  public function getAspectRatios()
  {
    return $this->aspectRatios;
  }
}


class_alias(CropHintsParams::class, 'Google_Service_Vision_CropHintsParams');
