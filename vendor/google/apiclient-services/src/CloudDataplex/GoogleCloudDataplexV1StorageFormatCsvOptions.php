<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1StorageFormatCsvOptions extends \Google\Model
{
  
  public $delimiter;
  
  public $encoding;
  
  public $headerRows;
  
  public $quote;

  
  public function setDelimiter($delimiter)
  {
    $this->delimiter = $delimiter;
  }
  
  public function getDelimiter()
  {
    return $this->delimiter;
  }
  
  public function setEncoding($encoding)
  {
    $this->encoding = $encoding;
  }
  
  public function getEncoding()
  {
    return $this->encoding;
  }
  
  public function setHeaderRows($headerRows)
  {
    $this->headerRows = $headerRows;
  }
  
  public function getHeaderRows()
  {
    return $this->headerRows;
  }
  
  public function setQuote($quote)
  {
    $this->quote = $quote;
  }
  
  public function getQuote()
  {
    return $this->quote;
  }
}


class_alias(GoogleCloudDataplexV1StorageFormatCsvOptions::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1StorageFormatCsvOptions');
