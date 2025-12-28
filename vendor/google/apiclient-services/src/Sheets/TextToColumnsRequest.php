<?php


namespace Google\Service\Sheets;

class TextToColumnsRequest extends \Google\Model
{
  
  public const DELIMITER_TYPE_DELIMITER_TYPE_UNSPECIFIED = 'DELIMITER_TYPE_UNSPECIFIED';
  
  public const DELIMITER_TYPE_COMMA = 'COMMA';
  
  public const DELIMITER_TYPE_SEMICOLON = 'SEMICOLON';
  
  public const DELIMITER_TYPE_PERIOD = 'PERIOD';
  
  public const DELIMITER_TYPE_SPACE = 'SPACE';
  
  public const DELIMITER_TYPE_CUSTOM = 'CUSTOM';
  
  public const DELIMITER_TYPE_AUTODETECT = 'AUTODETECT';
  
  public $delimiter;
  
  public $delimiterType;
  protected $sourceType = GridRange::class;
  protected $sourceDataType = '';

  
  public function setDelimiter($delimiter)
  {
    $this->delimiter = $delimiter;
  }
  
  public function getDelimiter()
  {
    return $this->delimiter;
  }
  
  public function setDelimiterType($delimiterType)
  {
    $this->delimiterType = $delimiterType;
  }
  
  public function getDelimiterType()
  {
    return $this->delimiterType;
  }
  
  public function setSource(GridRange $source)
  {
    $this->source = $source;
  }
  
  public function getSource()
  {
    return $this->source;
  }
}


class_alias(TextToColumnsRequest::class, 'Google_Service_Sheets_TextToColumnsRequest');
