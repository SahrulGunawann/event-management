<?php


namespace Google\Service\CloudAlloyDBAdmin;

class ExportClusterRequest extends \Google\Model
{
  protected $csvExportOptionsType = CsvExportOptions::class;
  protected $csvExportOptionsDataType = '';
  
  public $database;
  protected $gcsDestinationType = GcsDestination::class;
  protected $gcsDestinationDataType = '';
  protected $sqlExportOptionsType = SqlExportOptions::class;
  protected $sqlExportOptionsDataType = '';

  
  public function setCsvExportOptions(CsvExportOptions $csvExportOptions)
  {
    $this->csvExportOptions = $csvExportOptions;
  }
  
  public function getCsvExportOptions()
  {
    return $this->csvExportOptions;
  }
  
  public function setDatabase($database)
  {
    $this->database = $database;
  }
  
  public function getDatabase()
  {
    return $this->database;
  }
  
  public function setGcsDestination(GcsDestination $gcsDestination)
  {
    $this->gcsDestination = $gcsDestination;
  }
  
  public function getGcsDestination()
  {
    return $this->gcsDestination;
  }
  
  public function setSqlExportOptions(SqlExportOptions $sqlExportOptions)
  {
    $this->sqlExportOptions = $sqlExportOptions;
  }
  
  public function getSqlExportOptions()
  {
    return $this->sqlExportOptions;
  }
}


class_alias(ExportClusterRequest::class, 'Google_Service_CloudAlloyDBAdmin_ExportClusterRequest');
