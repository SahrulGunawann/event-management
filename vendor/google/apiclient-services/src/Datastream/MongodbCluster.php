<?php


namespace Google\Service\Datastream;

class MongodbCluster extends \Google\Collection
{
  protected $collection_key = 'databases';
  protected $databasesType = MongodbDatabase::class;
  protected $databasesDataType = 'array';

  
  public function setDatabases($databases)
  {
    $this->databases = $databases;
  }
  
  public function getDatabases()
  {
    return $this->databases;
  }
}


class_alias(MongodbCluster::class, 'Google_Service_Datastream_MongodbCluster');
