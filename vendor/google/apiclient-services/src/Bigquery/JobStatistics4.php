<?php


namespace Google\Service\Bigquery;

class JobStatistics4 extends \Google\Collection
{
  protected $collection_key = 'timeline';
  
  public $destinationUriFileCounts;
  
  public $inputBytes;
  protected $timelineType = QueryTimelineSample::class;
  protected $timelineDataType = 'array';

  
  public function setDestinationUriFileCounts($destinationUriFileCounts)
  {
    $this->destinationUriFileCounts = $destinationUriFileCounts;
  }
  
  public function getDestinationUriFileCounts()
  {
    return $this->destinationUriFileCounts;
  }
  
  public function setInputBytes($inputBytes)
  {
    $this->inputBytes = $inputBytes;
  }
  
  public function getInputBytes()
  {
    return $this->inputBytes;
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


class_alias(JobStatistics4::class, 'Google_Service_Bigquery_JobStatistics4');
