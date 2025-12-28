<?php


namespace Google\Service\Sheets;

class GradientRule extends \Google\Model
{
  protected $maxpointType = InterpolationPoint::class;
  protected $maxpointDataType = '';
  protected $midpointType = InterpolationPoint::class;
  protected $midpointDataType = '';
  protected $minpointType = InterpolationPoint::class;
  protected $minpointDataType = '';

  
  public function setMaxpoint(InterpolationPoint $maxpoint)
  {
    $this->maxpoint = $maxpoint;
  }
  
  public function getMaxpoint()
  {
    return $this->maxpoint;
  }
  
  public function setMidpoint(InterpolationPoint $midpoint)
  {
    $this->midpoint = $midpoint;
  }
  
  public function getMidpoint()
  {
    return $this->midpoint;
  }
  
  public function setMinpoint(InterpolationPoint $minpoint)
  {
    $this->minpoint = $minpoint;
  }
  
  public function getMinpoint()
  {
    return $this->minpoint;
  }
}


class_alias(GradientRule::class, 'Google_Service_Sheets_GradientRule');
