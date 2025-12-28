<?php


namespace Google\Service\PolyService;

class PresentationParams extends \Google\Model
{
  
  public $backgroundColor;
  
  public $colorSpace;
  
  public $orientingRotation;
  protected $orientingRotationType = Quaternion::class;
  protected $orientingRotationDataType = '';

  
  public function setBackgroundColor($backgroundColor)
  {
    $this->backgroundColor = $backgroundColor;
  }
  
  public function getBackgroundColor()
  {
    return $this->backgroundColor;
  }
  
  public function setColorSpace($colorSpace)
  {
    $this->colorSpace = $colorSpace;
  }
  
  public function getColorSpace()
  {
    return $this->colorSpace;
  }
  
  public function setOrientingRotation(Quaternion $orientingRotation)
  {
    $this->orientingRotation = $orientingRotation;
  }
  
  public function getOrientingRotation()
  {
    return $this->orientingRotation;
  }
}


class_alias(PresentationParams::class, 'Google_Service_PolyService_PresentationParams');
