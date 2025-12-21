<?php


namespace Google\Service\YouTube;

class InvideoPosition extends \Google\Model
{
  
  public const CORNER_POSITION_topLeft = 'topLeft';
  public const CORNER_POSITION_topRight = 'topRight';
  
  public const CORNER_POSITION_bottomLeft = 'bottomLeft';
  
  public const CORNER_POSITION_bottomRight = 'bottomRight';
  public const TYPE_corner = 'corner';
  
  public $cornerPosition;
  
  public $type;

  
  public function setCornerPosition($cornerPosition)
  {
    $this->cornerPosition = $cornerPosition;
  }
  
  public function getCornerPosition()
  {
    return $this->cornerPosition;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(InvideoPosition::class, 'Google_Service_YouTube_InvideoPosition');
