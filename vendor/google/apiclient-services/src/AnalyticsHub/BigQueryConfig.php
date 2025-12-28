<?php


namespace Google\Service\AnalyticsHub;

class BigQueryConfig extends \Google\Model
{
  
  public $dropUnknownFields;
  
  public $serviceAccountEmail;
  
  public $table;
  
  public $useTableSchema;
  
  public $useTopicSchema;
  
  public $writeMetadata;

  
  public function setDropUnknownFields($dropUnknownFields)
  {
    $this->dropUnknownFields = $dropUnknownFields;
  }
  
  public function getDropUnknownFields()
  {
    return $this->dropUnknownFields;
  }
  
  public function setServiceAccountEmail($serviceAccountEmail)
  {
    $this->serviceAccountEmail = $serviceAccountEmail;
  }
  
  public function getServiceAccountEmail()
  {
    return $this->serviceAccountEmail;
  }
  
  public function setTable($table)
  {
    $this->table = $table;
  }
  
  public function getTable()
  {
    return $this->table;
  }
  
  public function setUseTableSchema($useTableSchema)
  {
    $this->useTableSchema = $useTableSchema;
  }
  
  public function getUseTableSchema()
  {
    return $this->useTableSchema;
  }
  
  public function setUseTopicSchema($useTopicSchema)
  {
    $this->useTopicSchema = $useTopicSchema;
  }
  
  public function getUseTopicSchema()
  {
    return $this->useTopicSchema;
  }
  
  public function setWriteMetadata($writeMetadata)
  {
    $this->writeMetadata = $writeMetadata;
  }
  
  public function getWriteMetadata()
  {
    return $this->writeMetadata;
  }
}


class_alias(BigQueryConfig::class, 'Google_Service_AnalyticsHub_BigQueryConfig');
