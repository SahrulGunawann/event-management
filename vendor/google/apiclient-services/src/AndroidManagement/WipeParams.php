<?php


namespace Google\Service\AndroidManagement;

class WipeParams extends \Google\Collection
{
  protected $collection_key = 'wipeDataFlags';
  
  public $wipeDataFlags;
  protected $wipeReasonType = UserFacingMessage::class;
  protected $wipeReasonDataType = '';

  
  public function setWipeDataFlags($wipeDataFlags)
  {
    $this->wipeDataFlags = $wipeDataFlags;
  }
  
  public function getWipeDataFlags()
  {
    return $this->wipeDataFlags;
  }
  
  public function setWipeReason(UserFacingMessage $wipeReason)
  {
    $this->wipeReason = $wipeReason;
  }
  
  public function getWipeReason()
  {
    return $this->wipeReason;
  }
}


class_alias(WipeParams::class, 'Google_Service_AndroidManagement_WipeParams');
