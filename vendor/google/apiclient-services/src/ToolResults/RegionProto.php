<?php


namespace Google\Service\ToolResults;

class RegionProto extends \Google\Model
{
  
  public $heightPx;
  
  public $leftPx;
  
  public $topPx;
  
  public $widthPx;

  
  public function setHeightPx($heightPx)
  {
    $this->heightPx = $heightPx;
  }
  
  public function getHeightPx()
  {
    return $this->heightPx;
  }
  
  public function setLeftPx($leftPx)
  {
    $this->leftPx = $leftPx;
  }
  
  public function getLeftPx()
  {
    return $this->leftPx;
  }
  
  public function setTopPx($topPx)
  {
    $this->topPx = $topPx;
  }
  
  public function getTopPx()
  {
    return $this->topPx;
  }
  
  public function setWidthPx($widthPx)
  {
    $this->widthPx = $widthPx;
  }
  
  public function getWidthPx()
  {
    return $this->widthPx;
  }
}


class_alias(RegionProto::class, 'Google_Service_ToolResults_RegionProto');
