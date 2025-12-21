<?php


namespace Google\Service\Dfareporting;

class SiteCompanionSetting extends \Google\Collection
{
  protected $collection_key = 'enabledSizes';
  
  public $companionsDisabled;
  protected $enabledSizesType = Size::class;
  protected $enabledSizesDataType = 'array';
  
  public $imageOnly;
  
  public $kind;

  
  public function setCompanionsDisabled($companionsDisabled)
  {
    $this->companionsDisabled = $companionsDisabled;
  }
  
  public function getCompanionsDisabled()
  {
    return $this->companionsDisabled;
  }
  
  public function setEnabledSizes($enabledSizes)
  {
    $this->enabledSizes = $enabledSizes;
  }
  
  public function getEnabledSizes()
  {
    return $this->enabledSizes;
  }
  
  public function setImageOnly($imageOnly)
  {
    $this->imageOnly = $imageOnly;
  }
  
  public function getImageOnly()
  {
    return $this->imageOnly;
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


class_alias(SiteCompanionSetting::class, 'Google_Service_Dfareporting_SiteCompanionSetting');
