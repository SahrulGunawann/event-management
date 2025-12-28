<?php


namespace Google\Service\SQLAdmin;

class ExportContextSqlExportOptionsPostgresExportOptions extends \Google\Model
{
  
  public $clean;
  
  public $ifExists;

  
  public function setClean($clean)
  {
    $this->clean = $clean;
  }
  
  public function getClean()
  {
    return $this->clean;
  }
  
  public function setIfExists($ifExists)
  {
    $this->ifExists = $ifExists;
  }
  
  public function getIfExists()
  {
    return $this->ifExists;
  }
}


class_alias(ExportContextSqlExportOptionsPostgresExportOptions::class, 'Google_Service_SQLAdmin_ExportContextSqlExportOptionsPostgresExportOptions');
