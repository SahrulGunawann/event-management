<?php


namespace Google\Service\Transcoder;

class Image extends \Google\Model
{
  
  public $alpha;
  protected $resolutionType = NormalizedCoordinate::class;
  protected $resolutionDataType = '';
  
  public $uri;

  public function setAlpha($alpha)
  {
    $this->alpha = $alpha;
  }
  public function getAlpha()
  {
    return $this->alpha;
  }
  
  public function setResolution(NormalizedCoordinate $resolution)
  {
    $this->resolution = $resolution;
  }
  
  public function getResolution()
  {
    return $this->resolution;
  }
  
  public function setUri($uri)
  {
    $this->uri = $uri;
  }
  
  public function getUri()
  {
    return $this->uri;
  }
}


class_alias(Image::class, 'Google_Service_Transcoder_Image');
