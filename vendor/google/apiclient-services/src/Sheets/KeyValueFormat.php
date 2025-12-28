<?php


namespace Google\Service\Sheets;

class KeyValueFormat extends \Google\Model
{
  protected $positionType = TextPosition::class;
  protected $positionDataType = '';
  protected $textFormatType = TextFormat::class;
  protected $textFormatDataType = '';

  
  public function setPosition(TextPosition $position)
  {
    $this->position = $position;
  }
  
  public function getPosition()
  {
    return $this->position;
  }
  
  public function setTextFormat(TextFormat $textFormat)
  {
    $this->textFormat = $textFormat;
  }
  
  public function getTextFormat()
  {
    return $this->textFormat;
  }
}


class_alias(KeyValueFormat::class, 'Google_Service_Sheets_KeyValueFormat');
