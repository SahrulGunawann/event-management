<?php


namespace Google\Service\Slides;

class VideoProperties extends \Google\Model
{
  
  public $autoPlay;
  
  public $end;
  
  public $mute;
  protected $outlineType = Outline::class;
  protected $outlineDataType = '';
  
  public $start;

  
  public function setAutoPlay($autoPlay)
  {
    $this->autoPlay = $autoPlay;
  }
  
  public function getAutoPlay()
  {
    return $this->autoPlay;
  }
  
  public function setEnd($end)
  {
    $this->end = $end;
  }
  
  public function getEnd()
  {
    return $this->end;
  }
  
  public function setMute($mute)
  {
    $this->mute = $mute;
  }
  
  public function getMute()
  {
    return $this->mute;
  }
  
  public function setOutline(Outline $outline)
  {
    $this->outline = $outline;
  }
  
  public function getOutline()
  {
    return $this->outline;
  }
  
  public function setStart($start)
  {
    $this->start = $start;
  }
  
  public function getStart()
  {
    return $this->start;
  }
}


class_alias(VideoProperties::class, 'Google_Service_Slides_VideoProperties');
