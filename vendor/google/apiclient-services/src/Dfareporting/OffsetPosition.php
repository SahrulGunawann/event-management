<?php


namespace Google\Service\Dfareporting;

class OffsetPosition extends \Google\Model
{
  
  public $left;
  
  public $top;

  
  public function setLeft($left)
  {
    $this->left = $left;
  }
  
  public function getLeft()
  {
    return $this->left;
  }
  
  public function setTop($top)
  {
    $this->top = $top;
  }
  
  public function getTop()
  {
    return $this->top;
  }
}


class_alias(OffsetPosition::class, 'Google_Service_Dfareporting_OffsetPosition');
