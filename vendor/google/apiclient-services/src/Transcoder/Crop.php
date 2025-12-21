<?php


namespace Google\Service\Transcoder;

class Crop extends \Google\Model
{
  
  public $bottomPixels;
  
  public $leftPixels;
  
  public $rightPixels;
  
  public $topPixels;

  
  public function setBottomPixels($bottomPixels)
  {
    $this->bottomPixels = $bottomPixels;
  }
  
  public function getBottomPixels()
  {
    return $this->bottomPixels;
  }
  
  public function setLeftPixels($leftPixels)
  {
    $this->leftPixels = $leftPixels;
  }
  
  public function getLeftPixels()
  {
    return $this->leftPixels;
  }
  
  public function setRightPixels($rightPixels)
  {
    $this->rightPixels = $rightPixels;
  }
  
  public function getRightPixels()
  {
    return $this->rightPixels;
  }
  
  public function setTopPixels($topPixels)
  {
    $this->topPixels = $topPixels;
  }
  
  public function getTopPixels()
  {
    return $this->topPixels;
  }
}


class_alias(Crop::class, 'Google_Service_Transcoder_Crop');
