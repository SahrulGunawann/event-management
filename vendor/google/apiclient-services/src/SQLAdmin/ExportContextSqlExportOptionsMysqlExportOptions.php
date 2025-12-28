<?php


namespace Google\Service\SQLAdmin;

class ExportContextSqlExportOptionsMysqlExportOptions extends \Google\Model
{
  
  public $masterData;

  
  public function setMasterData($masterData)
  {
    $this->masterData = $masterData;
  }
  
  public function getMasterData()
  {
    return $this->masterData;
  }
}


class_alias(ExportContextSqlExportOptionsMysqlExportOptions::class, 'Google_Service_SQLAdmin_ExportContextSqlExportOptionsMysqlExportOptions');
