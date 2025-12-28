<?php


namespace Google\Service\MigrationCenterAPI;

class SqlServerSchemaDetails extends \Google\Model
{
  
  public $clrObjectCount;

  
  public function setClrObjectCount($clrObjectCount)
  {
    $this->clrObjectCount = $clrObjectCount;
  }
  
  public function getClrObjectCount()
  {
    return $this->clrObjectCount;
  }
}


class_alias(SqlServerSchemaDetails::class, 'Google_Service_MigrationCenterAPI_SqlServerSchemaDetails');
