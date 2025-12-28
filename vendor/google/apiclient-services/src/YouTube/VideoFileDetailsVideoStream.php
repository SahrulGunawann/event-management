<?php


namespace Google\Service\YouTube;

class VideoFileDetailsVideoStream extends \Google\Model
{
  public const ROTATION_none = 'none';
  public const ROTATION_clockwise = 'clockwise';
  public const ROTATION_upsideDown = 'upsideDown';
  public const ROTATION_counterClockwise = 'counterClockwise';
  public const ROTATION_other = 'other';
  
  public $aspectRatio;
  
  public $bitrateBps;
  
  public $codec;
  
  public $frameRateFps;
  
  public $heightPixels;
  
  public $rotation;
  
  public $vendor;
  
  public $widthPixels;

  public function setAspectRatio($aspectRatio)
  {
    $this->aspectRatio = $aspectRatio;
  }
  public function getAspectRatio()
  {
    return $this->aspectRatio;
  }
  
  public function setBitrateBps($bitrateBps)
  {
    $this->bitrateBps = $bitrateBps;
  }
  
  public function getBitrateBps()
  {
    return $this->bitrateBps;
  }
  
  public function setCodec($codec)
  {
    $this->codec = $codec;
  }
  
  public function getCodec()
  {
    return $this->codec;
  }
  public function setFrameRateFps($frameRateFps)
  {
    $this->frameRateFps = $frameRateFps;
  }
  public function getFrameRateFps()
  {
    return $this->frameRateFps;
  }
  
  public function setHeightPixels($heightPixels)
  {
    $this->heightPixels = $heightPixels;
  }
  
  public function getHeightPixels()
  {
    return $this->heightPixels;
  }
  
  public function setRotation($rotation)
  {
    $this->rotation = $rotation;
  }
  
  public function getRotation()
  {
    return $this->rotation;
  }
  
  public function setVendor($vendor)
  {
    $this->vendor = $vendor;
  }
  
  public function getVendor()
  {
    return $this->vendor;
  }
  
  public function setWidthPixels($widthPixels)
  {
    $this->widthPixels = $widthPixels;
  }
  
  public function getWidthPixels()
  {
    return $this->widthPixels;
  }
}


class_alias(VideoFileDetailsVideoStream::class, 'Google_Service_YouTube_VideoFileDetailsVideoStream');
