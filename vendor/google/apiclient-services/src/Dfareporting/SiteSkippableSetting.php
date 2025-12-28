<?php


namespace Google\Service\Dfareporting;

class SiteSkippableSetting extends \Google\Model
{
  
  public $kind;
  protected $progressOffsetType = VideoOffset::class;
  protected $progressOffsetDataType = '';
  protected $skipOffsetType = VideoOffset::class;
  protected $skipOffsetDataType = '';
  
  public $skippable;

  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setProgressOffset(VideoOffset $progressOffset)
  {
    $this->progressOffset = $progressOffset;
  }
  
  public function getProgressOffset()
  {
    return $this->progressOffset;
  }
  
  public function setSkipOffset(VideoOffset $skipOffset)
  {
    $this->skipOffset = $skipOffset;
  }
  
  public function getSkipOffset()
  {
    return $this->skipOffset;
  }
  
  public function setSkippable($skippable)
  {
    $this->skippable = $skippable;
  }
  
  public function getSkippable()
  {
    return $this->skippable;
  }
}


class_alias(SiteSkippableSetting::class, 'Google_Service_Dfareporting_SiteSkippableSetting');
