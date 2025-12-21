<?php


namespace Google\Service\Contentwarehouse;

class GoogleCloudDocumentaiV1Barcode extends \Google\Model
{
  
  public $format;
  
  public $rawValue;
  
  public $valueFormat;

  
  public function setFormat($format)
  {
    $this->format = $format;
  }
  
  public function getFormat()
  {
    return $this->format;
  }
  
  public function setRawValue($rawValue)
  {
    $this->rawValue = $rawValue;
  }
  
  public function getRawValue()
  {
    return $this->rawValue;
  }
  
  public function setValueFormat($valueFormat)
  {
    $this->valueFormat = $valueFormat;
  }
  
  public function getValueFormat()
  {
    return $this->valueFormat;
  }
}


class_alias(GoogleCloudDocumentaiV1Barcode::class, 'Google_Service_Contentwarehouse_GoogleCloudDocumentaiV1Barcode');
