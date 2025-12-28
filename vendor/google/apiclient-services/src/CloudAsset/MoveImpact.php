<?php


namespace Google\Service\CloudAsset;

class MoveImpact extends \Google\Model
{
  
  public $detail;

  
  public function setDetail($detail)
  {
    $this->detail = $detail;
  }
  
  public function getDetail()
  {
    return $this->detail;
  }
}


class_alias(MoveImpact::class, 'Google_Service_CloudAsset_MoveImpact');
