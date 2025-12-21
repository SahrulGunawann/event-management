<?php


namespace Google\Service\Bigquery;

class LoadQueryStatistics extends \Google\Model
{
  
  public $badRecords;
  
  public $bytesTransferred;
  
  public $inputFileBytes;
  
  public $inputFiles;
  
  public $outputBytes;
  
  public $outputRows;

  
  public function setBadRecords($badRecords)
  {
    $this->badRecords = $badRecords;
  }
  
  public function getBadRecords()
  {
    return $this->badRecords;
  }
  
  public function setBytesTransferred($bytesTransferred)
  {
    $this->bytesTransferred = $bytesTransferred;
  }
  
  public function getBytesTransferred()
  {
    return $this->bytesTransferred;
  }
  
  public function setInputFileBytes($inputFileBytes)
  {
    $this->inputFileBytes = $inputFileBytes;
  }
  
  public function getInputFileBytes()
  {
    return $this->inputFileBytes;
  }
  
  public function setInputFiles($inputFiles)
  {
    $this->inputFiles = $inputFiles;
  }
  
  public function getInputFiles()
  {
    return $this->inputFiles;
  }
  
  public function setOutputBytes($outputBytes)
  {
    $this->outputBytes = $outputBytes;
  }
  
  public function getOutputBytes()
  {
    return $this->outputBytes;
  }
  
  public function setOutputRows($outputRows)
  {
    $this->outputRows = $outputRows;
  }
  
  public function getOutputRows()
  {
    return $this->outputRows;
  }
}


class_alias(LoadQueryStatistics::class, 'Google_Service_Bigquery_LoadQueryStatistics');
