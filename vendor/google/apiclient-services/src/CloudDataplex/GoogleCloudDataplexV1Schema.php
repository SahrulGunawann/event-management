<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1Schema extends \Google\Collection
{
  
  public const PARTITION_STYLE_PARTITION_STYLE_UNSPECIFIED = 'PARTITION_STYLE_UNSPECIFIED';
  
  public const PARTITION_STYLE_HIVE_COMPATIBLE = 'HIVE_COMPATIBLE';
  protected $collection_key = 'partitionFields';
  protected $fieldsType = GoogleCloudDataplexV1SchemaSchemaField::class;
  protected $fieldsDataType = 'array';
  protected $partitionFieldsType = GoogleCloudDataplexV1SchemaPartitionField::class;
  protected $partitionFieldsDataType = 'array';
  
  public $partitionStyle;
  
  public $userManaged;

  
  public function setFields($fields)
  {
    $this->fields = $fields;
  }
  
  public function getFields()
  {
    return $this->fields;
  }
  
  public function setPartitionFields($partitionFields)
  {
    $this->partitionFields = $partitionFields;
  }
  
  public function getPartitionFields()
  {
    return $this->partitionFields;
  }
  
  public function setPartitionStyle($partitionStyle)
  {
    $this->partitionStyle = $partitionStyle;
  }
  
  public function getPartitionStyle()
  {
    return $this->partitionStyle;
  }
  
  public function setUserManaged($userManaged)
  {
    $this->userManaged = $userManaged;
  }
  
  public function getUserManaged()
  {
    return $this->userManaged;
  }
}


class_alias(GoogleCloudDataplexV1Schema::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1Schema');
