<?php


namespace Google\Service\Dfareporting;

class TranscodeSetting extends \Google\Collection
{
  protected $collection_key = 'enabledVideoFormats';
  
  public $enabledVideoFormats;
  
  public $kind;

  
  public function setEnabledVideoFormats($enabledVideoFormats)
  {
    $this->enabledVideoFormats = $enabledVideoFormats;
  }
  
  public function getEnabledVideoFormats()
  {
    return $this->enabledVideoFormats;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
}


class_alias(TranscodeSetting::class, 'Google_Service_Dfareporting_TranscodeSetting');
