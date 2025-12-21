<?php


namespace Google\Service\Sheets;

class TextPosition extends \Google\Model
{
  
  public const HORIZONTAL_ALIGNMENT_HORIZONTAL_ALIGN_UNSPECIFIED = 'HORIZONTAL_ALIGN_UNSPECIFIED';
  
  public const HORIZONTAL_ALIGNMENT_LEFT = 'LEFT';
  
  public const HORIZONTAL_ALIGNMENT_CENTER = 'CENTER';
  
  public const HORIZONTAL_ALIGNMENT_RIGHT = 'RIGHT';
  
  public $horizontalAlignment;

  
  public function setHorizontalAlignment($horizontalAlignment)
  {
    $this->horizontalAlignment = $horizontalAlignment;
  }
  
  public function getHorizontalAlignment()
  {
    return $this->horizontalAlignment;
  }
}


class_alias(TextPosition::class, 'Google_Service_Sheets_TextPosition');
