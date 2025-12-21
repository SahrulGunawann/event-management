<?php


namespace Google\Service\AreaInsights;

class LocationFilter extends \Google\Model
{
  protected $circleType = Circle::class;
  protected $circleDataType = '';
  protected $customAreaType = CustomArea::class;
  protected $customAreaDataType = '';
  protected $regionType = Region::class;
  protected $regionDataType = '';

  
  public function setCircle(Circle $circle)
  {
    $this->circle = $circle;
  }
  
  public function getCircle()
  {
    return $this->circle;
  }
  
  public function setCustomArea(CustomArea $customArea)
  {
    $this->customArea = $customArea;
  }
  
  public function getCustomArea()
  {
    return $this->customArea;
  }
  
  public function setRegion(Region $region)
  {
    $this->region = $region;
  }
  
  public function getRegion()
  {
    return $this->region;
  }
}


class_alias(LocationFilter::class, 'Google_Service_AreaInsights_LocationFilter');
