<?php


namespace Google\Service\Bigquery;

class CsvOptions extends \Google\Collection
{
  protected $collection_key = 'nullMarkers';
  
  public $allowJaggedRows;
  
  public $allowQuotedNewlines;
  
  public $encoding;
  
  public $fieldDelimiter;
  
  public $nullMarker;
  
  public $nullMarkers;
  
  public $preserveAsciiControlCharacters;
  
  public $quote;
  
  public $skipLeadingRows;
  
  public $sourceColumnMatch;

  
  public function setAllowJaggedRows($allowJaggedRows)
  {
    $this->allowJaggedRows = $allowJaggedRows;
  }
  
  public function getAllowJaggedRows()
  {
    return $this->allowJaggedRows;
  }
  
  public function setAllowQuotedNewlines($allowQuotedNewlines)
  {
    $this->allowQuotedNewlines = $allowQuotedNewlines;
  }
  
  public function getAllowQuotedNewlines()
  {
    return $this->allowQuotedNewlines;
  }
  
  public function setEncoding($encoding)
  {
    $this->encoding = $encoding;
  }
  
  public function getEncoding()
  {
    return $this->encoding;
  }
  
  public function setFieldDelimiter($fieldDelimiter)
  {
    $this->fieldDelimiter = $fieldDelimiter;
  }
  
  public function getFieldDelimiter()
  {
    return $this->fieldDelimiter;
  }
  
  public function setNullMarker($nullMarker)
  {
    $this->nullMarker = $nullMarker;
  }
  
  public function getNullMarker()
  {
    return $this->nullMarker;
  }
  
  public function setNullMarkers($nullMarkers)
  {
    $this->nullMarkers = $nullMarkers;
  }
  
  public function getNullMarkers()
  {
    return $this->nullMarkers;
  }
  
  public function setPreserveAsciiControlCharacters($preserveAsciiControlCharacters)
  {
    $this->preserveAsciiControlCharacters = $preserveAsciiControlCharacters;
  }
  
  public function getPreserveAsciiControlCharacters()
  {
    return $this->preserveAsciiControlCharacters;
  }
  
  public function setQuote($quote)
  {
    $this->quote = $quote;
  }
  
  public function getQuote()
  {
    return $this->quote;
  }
  
  public function setSkipLeadingRows($skipLeadingRows)
  {
    $this->skipLeadingRows = $skipLeadingRows;
  }
  
  public function getSkipLeadingRows()
  {
    return $this->skipLeadingRows;
  }
  
  public function setSourceColumnMatch($sourceColumnMatch)
  {
    $this->sourceColumnMatch = $sourceColumnMatch;
  }
  
  public function getSourceColumnMatch()
  {
    return $this->sourceColumnMatch;
  }
}


class_alias(CsvOptions::class, 'Google_Service_Bigquery_CsvOptions');
