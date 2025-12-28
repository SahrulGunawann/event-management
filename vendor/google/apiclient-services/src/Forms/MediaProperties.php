<?php


namespace Google\Service\Forms;

class MediaProperties extends \Google\Model
{
  
  public const ALIGNMENT_ALIGNMENT_UNSPECIFIED = 'ALIGNMENT_UNSPECIFIED';
  
  public const ALIGNMENT_LEFT = 'LEFT';
  
  public const ALIGNMENT_RIGHT = 'RIGHT';
  
  public const ALIGNMENT_CENTER = 'CENTER';
  
  public $alignment;
  
  public $width;

  
  public function setAlignment($alignment)
  {
    $this->alignment = $alignment;
  }
  
  public function getAlignment()
  {
    return $this->alignment;
  }
  
  public function setWidth($width)
  {
    $this->width = $width;
  }
  
  public function getWidth()
  {
    return $this->width;
  }
}


class_alias(MediaProperties::class, 'Google_Service_Forms_MediaProperties');
