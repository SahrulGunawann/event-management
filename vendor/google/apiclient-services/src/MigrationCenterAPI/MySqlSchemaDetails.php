<?php


namespace Google\Service\MigrationCenterAPI;

class MySqlSchemaDetails extends \Google\Collection
{
  protected $collection_key = 'storageEngines';
  protected $storageEnginesType = MySqlStorageEngineDetails::class;
  protected $storageEnginesDataType = 'array';

  
  public function setStorageEngines($storageEngines)
  {
    $this->storageEngines = $storageEngines;
  }
  
  public function getStorageEngines()
  {
    return $this->storageEngines;
  }
}


class_alias(MySqlSchemaDetails::class, 'Google_Service_MigrationCenterAPI_MySqlSchemaDetails');
