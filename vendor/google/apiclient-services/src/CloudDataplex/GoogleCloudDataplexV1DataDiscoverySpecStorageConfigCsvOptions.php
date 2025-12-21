<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1DataDiscoverySpecStorageConfigCsvOptions extends \Google\Model
{
  
  public $delimiter;
  
  public $encoding;
  
  public $headerRows;
  
  public $quote;
  
  public $typeInferenceDisabled;

  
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
  
  public function setTypeInferenceDisabled($typeInferenceDisabled)
  {
    $this->typeInferenceDisabled = $typeInferenceDisabled;
  }
  
  public function getTypeInferenceDisabled()
  {
    return $this->typeInferenceDisabled;
  }
}


class_alias(GoogleCloudDataplexV1DataDiscoverySpecStorageConfigCsvOptions::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1DataDiscoverySpecStorageConfigCsvOptions');
