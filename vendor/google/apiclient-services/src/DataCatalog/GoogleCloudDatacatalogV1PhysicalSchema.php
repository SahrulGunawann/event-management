<?php


namespace Google\Service\DataCatalog;

class GoogleCloudDatacatalogV1PhysicalSchema extends \Google\Model
{
  protected $avroType = GoogleCloudDatacatalogV1PhysicalSchemaAvroSchema::class;
  protected $avroDataType = '';
  protected $csvType = GoogleCloudDatacatalogV1PhysicalSchemaCsvSchema::class;
  protected $csvDataType = '';
  protected $orcType = GoogleCloudDatacatalogV1PhysicalSchemaOrcSchema::class;
  protected $orcDataType = '';
  protected $parquetType = GoogleCloudDatacatalogV1PhysicalSchemaParquetSchema::class;
  protected $parquetDataType = '';
  protected $protobufType = GoogleCloudDatacatalogV1PhysicalSchemaProtobufSchema::class;
  protected $protobufDataType = '';
  protected $thriftType = GoogleCloudDatacatalogV1PhysicalSchemaThriftSchema::class;
  protected $thriftDataType = '';

  
  public function setAvro(GoogleCloudDatacatalogV1PhysicalSchemaAvroSchema $avro)
  {
    $this->avro = $avro;
  }
  
  public function getAvro()
  {
    return $this->avro;
  }
  
  public function setCsv(GoogleCloudDatacatalogV1PhysicalSchemaCsvSchema $csv)
  {
    $this->csv = $csv;
  }
  
  public function getCsv()
  {
    return $this->csv;
  }
  
  public function setOrc(GoogleCloudDatacatalogV1PhysicalSchemaOrcSchema $orc)
  {
    $this->orc = $orc;
  }
  
  public function getOrc()
  {
    return $this->orc;
  }
  
  public function setParquet(GoogleCloudDatacatalogV1PhysicalSchemaParquetSchema $parquet)
  {
    $this->parquet = $parquet;
  }
  
  public function getParquet()
  {
    return $this->parquet;
  }
  
  public function setProtobuf(GoogleCloudDatacatalogV1PhysicalSchemaProtobufSchema $protobuf)
  {
    $this->protobuf = $protobuf;
  }
  
  public function getProtobuf()
  {
    return $this->protobuf;
  }
  
  public function setThrift(GoogleCloudDatacatalogV1PhysicalSchemaThriftSchema $thrift)
  {
    $this->thrift = $thrift;
  }
  
  public function getThrift()
  {
    return $this->thrift;
  }
}


class_alias(GoogleCloudDatacatalogV1PhysicalSchema::class, 'Google_Service_DataCatalog_GoogleCloudDatacatalogV1PhysicalSchema');
