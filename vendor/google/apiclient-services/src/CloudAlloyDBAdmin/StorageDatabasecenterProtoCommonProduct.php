<?php


namespace Google\Service\CloudAlloyDBAdmin;

class StorageDatabasecenterProtoCommonProduct extends \Google\Model
{
  
  public const ENGINE_ENGINE_UNSPECIFIED = 'ENGINE_UNSPECIFIED';
  
  public const ENGINE_ENGINE_MYSQL = 'ENGINE_MYSQL';
  
  public const ENGINE_MYSQL = 'MYSQL';
  
  public const ENGINE_ENGINE_POSTGRES = 'ENGINE_POSTGRES';
  
  public const ENGINE_POSTGRES = 'POSTGRES';
  
  public const ENGINE_ENGINE_SQL_SERVER = 'ENGINE_SQL_SERVER';
  
  public const ENGINE_SQL_SERVER = 'SQL_SERVER';
  
  public const ENGINE_ENGINE_NATIVE = 'ENGINE_NATIVE';
  
  public const ENGINE_NATIVE = 'NATIVE';
  
  public const ENGINE_ENGINE_CLOUD_SPANNER_WITH_POSTGRES_DIALECT = 'ENGINE_CLOUD_SPANNER_WITH_POSTGRES_DIALECT';
  
  public const ENGINE_ENGINE_CLOUD_SPANNER_WITH_GOOGLESQL_DIALECT = 'ENGINE_CLOUD_SPANNER_WITH_GOOGLESQL_DIALECT';
  
  public const ENGINE_ENGINE_MEMORYSTORE_FOR_REDIS = 'ENGINE_MEMORYSTORE_FOR_REDIS';
  
  public const ENGINE_ENGINE_MEMORYSTORE_FOR_REDIS_CLUSTER = 'ENGINE_MEMORYSTORE_FOR_REDIS_CLUSTER';
  
  public const ENGINE_ENGINE_OTHER = 'ENGINE_OTHER';
  
  public const ENGINE_ENGINE_FIRESTORE_WITH_NATIVE_MODE = 'ENGINE_FIRESTORE_WITH_NATIVE_MODE';
  
  public const ENGINE_ENGINE_FIRESTORE_WITH_DATASTORE_MODE = 'ENGINE_FIRESTORE_WITH_DATASTORE_MODE';
  
  public const ENGINE_ENGINE_FIRESTORE_WITH_MONGODB_COMPATIBILITY_MODE = 'ENGINE_FIRESTORE_WITH_MONGODB_COMPATIBILITY_MODE';
  
  public const ENGINE_ENGINE_EXADATA_ORACLE = 'ENGINE_EXADATA_ORACLE';
  
  public const ENGINE_ENGINE_ADB_SERVERLESS_ORACLE = 'ENGINE_ADB_SERVERLESS_ORACLE';
  
  public const TYPE_PRODUCT_TYPE_UNSPECIFIED = 'PRODUCT_TYPE_UNSPECIFIED';
  
  public const TYPE_PRODUCT_TYPE_CLOUD_SQL = 'PRODUCT_TYPE_CLOUD_SQL';
  
  public const TYPE_CLOUD_SQL = 'CLOUD_SQL';
  
  public const TYPE_PRODUCT_TYPE_ALLOYDB = 'PRODUCT_TYPE_ALLOYDB';
  
  public const TYPE_ALLOYDB = 'ALLOYDB';
  
  public const TYPE_PRODUCT_TYPE_SPANNER = 'PRODUCT_TYPE_SPANNER';
  
  public const TYPE_PRODUCT_TYPE_ON_PREM = 'PRODUCT_TYPE_ON_PREM';
  
  public const TYPE_ON_PREM = 'ON_PREM';
  
  public const TYPE_PRODUCT_TYPE_MEMORYSTORE = 'PRODUCT_TYPE_MEMORYSTORE';
  
  public const TYPE_PRODUCT_TYPE_BIGTABLE = 'PRODUCT_TYPE_BIGTABLE';
  
  public const TYPE_PRODUCT_TYPE_FIRESTORE = 'PRODUCT_TYPE_FIRESTORE';
  
  public const TYPE_PRODUCT_TYPE_COMPUTE_ENGINE = 'PRODUCT_TYPE_COMPUTE_ENGINE';
  
  public const TYPE_PRODUCT_TYPE_ORACLE_ON_GCP = 'PRODUCT_TYPE_ORACLE_ON_GCP';
  
  public const TYPE_PRODUCT_TYPE_BIGQUERY = 'PRODUCT_TYPE_BIGQUERY';
  
  public const TYPE_PRODUCT_TYPE_OTHER = 'PRODUCT_TYPE_OTHER';
  
  public $engine;
  
  public $minorVersion;
  
  public $type;
  
  public $version;

  
  public function setEngine($engine)
  {
    $this->engine = $engine;
  }
  
  public function getEngine()
  {
    return $this->engine;
  }
  
  public function setMinorVersion($minorVersion)
  {
    $this->minorVersion = $minorVersion;
  }
  
  public function getMinorVersion()
  {
    return $this->minorVersion;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
  
  public function setVersion($version)
  {
    $this->version = $version;
  }
  
  public function getVersion()
  {
    return $this->version;
  }
}


class_alias(StorageDatabasecenterProtoCommonProduct::class, 'Google_Service_CloudAlloyDBAdmin_StorageDatabasecenterProtoCommonProduct');
