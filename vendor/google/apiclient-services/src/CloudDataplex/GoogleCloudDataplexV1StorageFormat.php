<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1StorageFormat extends \Google\Model
{
  
  public const COMPRESSION_FORMAT_COMPRESSION_FORMAT_UNSPECIFIED = 'COMPRESSION_FORMAT_UNSPECIFIED';
  
  public const COMPRESSION_FORMAT_GZIP = 'GZIP';
  
  public const COMPRESSION_FORMAT_BZIP2 = 'BZIP2';
  
  public const FORMAT_FORMAT_UNSPECIFIED = 'FORMAT_UNSPECIFIED';
  
  public const FORMAT_PARQUET = 'PARQUET';
  
  public const FORMAT_AVRO = 'AVRO';
  
  public const FORMAT_ORC = 'ORC';
  
  public const FORMAT_CSV = 'CSV';
  
  public const FORMAT_JSON = 'JSON';
  
  public const FORMAT_IMAGE = 'IMAGE';
  
  public const FORMAT_AUDIO = 'AUDIO';
  
  public const FORMAT_VIDEO = 'VIDEO';
  
  public const FORMAT_TEXT = 'TEXT';
  
  public const FORMAT_TFRECORD = 'TFRECORD';
  
  public const FORMAT_OTHER = 'OTHER';
  
  public const FORMAT_UNKNOWN = 'UNKNOWN';
  
  public $compressionFormat;
  protected $csvType = GoogleCloudDataplexV1StorageFormatCsvOptions::class;
  protected $csvDataType = '';
  
  public $format;
  protected $icebergType = GoogleCloudDataplexV1StorageFormatIcebergOptions::class;
  protected $icebergDataType = '';
  protected $jsonType = GoogleCloudDataplexV1StorageFormatJsonOptions::class;
  protected $jsonDataType = '';
  
  public $mimeType;

  
  public function setCompressionFormat($compressionFormat)
  {
    $this->compressionFormat = $compressionFormat;
  }
  
  public function getCompressionFormat()
  {
    return $this->compressionFormat;
  }
  
  public function setCsv(GoogleCloudDataplexV1StorageFormatCsvOptions $csv)
  {
    $this->csv = $csv;
  }
  
  public function getCsv()
  {
    return $this->csv;
  }
  
  public function setFormat($format)
  {
    $this->format = $format;
  }
  
  public function getFormat()
  {
    return $this->format;
  }
  
  public function setIceberg(GoogleCloudDataplexV1StorageFormatIcebergOptions $iceberg)
  {
    $this->iceberg = $iceberg;
  }
  
  public function getIceberg()
  {
    return $this->iceberg;
  }
  
  public function setJson(GoogleCloudDataplexV1StorageFormatJsonOptions $json)
  {
    $this->json = $json;
  }
  
  public function getJson()
  {
    return $this->json;
  }
  
  public function setMimeType($mimeType)
  {
    $this->mimeType = $mimeType;
  }
  
  public function getMimeType()
  {
    return $this->mimeType;
  }
}


class_alias(GoogleCloudDataplexV1StorageFormat::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1StorageFormat');
