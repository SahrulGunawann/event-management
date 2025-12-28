<?php


namespace Google\Service\Datastream;

class MysqlRdbms extends \Google\Collection
{
  protected $collection_key = 'mysqlDatabases';
  protected $mysqlDatabasesType = MysqlDatabase::class;
  protected $mysqlDatabasesDataType = 'array';

  
  public function setMysqlDatabases($mysqlDatabases)
  {
    $this->mysqlDatabases = $mysqlDatabases;
  }
  
  public function getMysqlDatabases()
  {
    return $this->mysqlDatabases;
  }
}


class_alias(MysqlRdbms::class, 'Google_Service_Datastream_MysqlRdbms');
