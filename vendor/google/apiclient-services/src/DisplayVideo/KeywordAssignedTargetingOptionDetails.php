<?php


namespace Google\Service\DisplayVideo;

class KeywordAssignedTargetingOptionDetails extends \Google\Model
{
  
  public $keyword;
  
  public $negative;

  
  public function setKeyword($keyword)
  {
    $this->keyword = $keyword;
  }
  
  public function getKeyword()
  {
    return $this->keyword;
  }
  
  public function setNegative($negative)
  {
    $this->negative = $negative;
  }
  
  public function getNegative()
  {
    return $this->negative;
  }
}


class_alias(KeywordAssignedTargetingOptionDetails::class, 'Google_Service_DisplayVideo_KeywordAssignedTargetingOptionDetails');
