<?php


namespace Google\Service\Bigquery;

class JobStatistics3 extends \Google\Collection
{
  protected $collection_key = 'timeline';
  
  public $badRecords;
  
  public $inputFileBytes;
  
  public $inputFiles;
  
  public $outputBytes;
  
  public $outputRows;
  protected $timelineType = QueryTimelineSample::class;
  protected $timelineDataType = 'array';

  
  public function setBadRecords($badRecords)
  {
    $this->badRecords = $badRecords;
  }
  
  public function getBadRecords()
  {
    return $this->badRecords;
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
  
  public function setTimeline($timeline)
  {
    $this->timeline = $timeline;
  }
  
  public function getTimeline()
  {
    return $this->timeline;
  }
}


class_alias(JobStatistics3::class, 'Google_Service_Bigquery_JobStatistics3');
