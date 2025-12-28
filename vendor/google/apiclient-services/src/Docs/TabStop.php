<?php


namespace Google\Service\Docs;

class TabStop extends \Google\Model
{
  
  public const ALIGNMENT_TAB_STOP_ALIGNMENT_UNSPECIFIED = 'TAB_STOP_ALIGNMENT_UNSPECIFIED';
  
  public const ALIGNMENT_START = 'START';
  
  public const ALIGNMENT_CENTER = 'CENTER';
  
  public const ALIGNMENT_END = 'END';
  
  public $alignment;
  protected $offsetType = Dimension::class;
  protected $offsetDataType = '';

  
  public function setAlignment($alignment)
  {
    $this->alignment = $alignment;
  }
  
  public function getAlignment()
  {
    return $this->alignment;
  }
  
  public function setOffset(Dimension $offset)
  {
    $this->offset = $offset;
  }
  
  public function getOffset()
  {
    return $this->offset;
  }
}


class_alias(TabStop::class, 'Google_Service_Docs_TabStop');
