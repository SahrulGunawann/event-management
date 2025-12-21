<?php


namespace Google\Service\Sheets;

class TextFormatRun extends \Google\Model
{
  protected $formatType = TextFormat::class;
  protected $formatDataType = '';
  
  public $startIndex;

  
  public function setFormat(TextFormat $format)
  {
    $this->format = $format;
  }
  
  public function getFormat()
  {
    return $this->format;
  }
  
  public function setStartIndex($startIndex)
  {
    $this->startIndex = $startIndex;
  }
  
  public function getStartIndex()
  {
    return $this->startIndex;
  }
}


class_alias(TextFormatRun::class, 'Google_Service_Sheets_TextFormatRun');
