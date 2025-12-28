<?php


namespace Google\Service\Bigquery;

class ExportDataStatistics extends \Google\Model
{
  
  public $fileCount;
  
  public $rowCount;

  
  public function setFileCount($fileCount)
  {
    $this->fileCount = $fileCount;
  }
  
  public function getFileCount()
  {
    return $this->fileCount;
  }
  
  public function setRowCount($rowCount)
  {
    $this->rowCount = $rowCount;
  }
  
  public function getRowCount()
  {
    return $this->rowCount;
  }
}


class_alias(ExportDataStatistics::class, 'Google_Service_Bigquery_ExportDataStatistics');
