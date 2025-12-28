<?php


namespace Google\Service\Forms;

class ScaleQuestion extends \Google\Model
{
  
  public $high;
  
  public $highLabel;
  
  public $low;
  
  public $lowLabel;

  
  public function setHigh($high)
  {
    $this->high = $high;
  }
  
  public function getHigh()
  {
    return $this->high;
  }
  
  public function setHighLabel($highLabel)
  {
    $this->highLabel = $highLabel;
  }
  
  public function getHighLabel()
  {
    return $this->highLabel;
  }
  
  public function setLow($low)
  {
    $this->low = $low;
  }
  
  public function getLow()
  {
    return $this->low;
  }
  
  public function setLowLabel($lowLabel)
  {
    $this->lowLabel = $lowLabel;
  }
  
  public function getLowLabel()
  {
    return $this->lowLabel;
  }
}


class_alias(ScaleQuestion::class, 'Google_Service_Forms_ScaleQuestion');
