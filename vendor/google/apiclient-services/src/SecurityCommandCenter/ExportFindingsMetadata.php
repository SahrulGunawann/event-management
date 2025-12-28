<?php


namespace Google\Service\SecurityCommandCenter;

class ExportFindingsMetadata extends \Google\Model
{
  protected $bigQueryDestinationType = BigQueryDestination::class;
  protected $bigQueryDestinationDataType = '';
  
  public $exportStartTime;

  
  public function setBigQueryDestination(BigQueryDestination $bigQueryDestination)
  {
    $this->bigQueryDestination = $bigQueryDestination;
  }
  
  public function getBigQueryDestination()
  {
    return $this->bigQueryDestination;
  }
  
  public function setExportStartTime($exportStartTime)
  {
    $this->exportStartTime = $exportStartTime;
  }
  
  public function getExportStartTime()
  {
    return $this->exportStartTime;
  }
}


class_alias(ExportFindingsMetadata::class, 'Google_Service_SecurityCommandCenter_ExportFindingsMetadata');
