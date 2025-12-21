<?php


namespace Google\Service\Transcoder;

class YadifConfig extends \Google\Model
{
  
  public $deinterlaceAllFrames;
  
  public $disableSpatialInterlacing;
  
  public $mode;
  
  public $parity;

  
  public function setDeinterlaceAllFrames($deinterlaceAllFrames)
  {
    $this->deinterlaceAllFrames = $deinterlaceAllFrames;
  }
  
  public function getDeinterlaceAllFrames()
  {
    return $this->deinterlaceAllFrames;
  }
  
  public function setDisableSpatialInterlacing($disableSpatialInterlacing)
  {
    $this->disableSpatialInterlacing = $disableSpatialInterlacing;
  }
  
  public function getDisableSpatialInterlacing()
  {
    return $this->disableSpatialInterlacing;
  }
  
  public function setMode($mode)
  {
    $this->mode = $mode;
  }
  
  public function getMode()
  {
    return $this->mode;
  }
  
  public function setParity($parity)
  {
    $this->parity = $parity;
  }
  
  public function getParity()
  {
    return $this->parity;
  }
}


class_alias(YadifConfig::class, 'Google_Service_Transcoder_YadifConfig');
