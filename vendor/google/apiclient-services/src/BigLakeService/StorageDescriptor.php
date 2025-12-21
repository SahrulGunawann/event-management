<?php


namespace Google\Service\BigLakeService;

class StorageDescriptor extends \Google\Model
{
  
  public $inputFormat;
  
  public $locationUri;
  
  public $outputFormat;
  protected $serdeInfoType = SerDeInfo::class;
  protected $serdeInfoDataType = '';

  
  public function setInputFormat($inputFormat)
  {
    $this->inputFormat = $inputFormat;
  }
  
  public function getInputFormat()
  {
    return $this->inputFormat;
  }
  
  public function setLocationUri($locationUri)
  {
    $this->locationUri = $locationUri;
  }
  
  public function getLocationUri()
  {
    return $this->locationUri;
  }
  
  public function setOutputFormat($outputFormat)
  {
    $this->outputFormat = $outputFormat;
  }
  
  public function getOutputFormat()
  {
    return $this->outputFormat;
  }
  
  public function setSerdeInfo(SerDeInfo $serdeInfo)
  {
    $this->serdeInfo = $serdeInfo;
  }
  
  public function getSerdeInfo()
  {
    return $this->serdeInfo;
  }
}


class_alias(StorageDescriptor::class, 'Google_Service_BigLakeService_StorageDescriptor');
