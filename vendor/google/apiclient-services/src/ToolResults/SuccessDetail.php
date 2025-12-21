<?php


namespace Google\Service\ToolResults;

class SuccessDetail extends \Google\Model
{
  
  public $otherNativeCrash;

  
  public function setOtherNativeCrash($otherNativeCrash)
  {
    $this->otherNativeCrash = $otherNativeCrash;
  }
  
  public function getOtherNativeCrash()
  {
    return $this->otherNativeCrash;
  }
}


class_alias(SuccessDetail::class, 'Google_Service_ToolResults_SuccessDetail');
