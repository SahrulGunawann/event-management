<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1ZoneDiscoverySpecCsvOptions extends \Google\Model
{
  
  public $delimiter;
  
  public $disableTypeInference;
  
  public $encoding;
  
  public $headerRows;

  
  public function setDelimiter($delimiter)
  {
    $this->delimiter = $delimiter;
  }
  
  public function getDelimiter()
  {
    return $this->delimiter;
  }
  
  public function setDisableTypeInference($disableTypeInference)
  {
    $this->disableTypeInference = $disableTypeInference;
  }
  
  public function getDisableTypeInference()
  {
    return $this->disableTypeInference;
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
}


class_alias(GoogleCloudDataplexV1ZoneDiscoverySpecCsvOptions::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1ZoneDiscoverySpecCsvOptions');
