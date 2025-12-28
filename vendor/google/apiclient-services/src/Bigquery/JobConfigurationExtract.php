<?php


namespace Google\Service\Bigquery;

class JobConfigurationExtract extends \Google\Collection
{
  protected $collection_key = 'destinationUris';
  
  public $compression;
  
  public $destinationFormat;
  
  public $destinationUri;
  
  public $destinationUris;
  
  public $fieldDelimiter;
  protected $modelExtractOptionsType = ModelExtractOptions::class;
  protected $modelExtractOptionsDataType = '';
  
  public $printHeader;
  protected $sourceModelType = ModelReference::class;
  protected $sourceModelDataType = '';
  protected $sourceTableType = TableReference::class;
  protected $sourceTableDataType = '';
  
  public $useAvroLogicalTypes;

  
  public function setCompression($compression)
  {
    $this->compression = $compression;
  }
  
  public function getCompression()
  {
    return $this->compression;
  }
  
  public function setDestinationFormat($destinationFormat)
  {
    $this->destinationFormat = $destinationFormat;
  }
  
  public function getDestinationFormat()
  {
    return $this->destinationFormat;
  }
  
  public function setDestinationUri($destinationUri)
  {
    $this->destinationUri = $destinationUri;
  }
  
  public function getDestinationUri()
  {
    return $this->destinationUri;
  }
  
  public function setDestinationUris($destinationUris)
  {
    $this->destinationUris = $destinationUris;
  }
  
  public function getDestinationUris()
  {
    return $this->destinationUris;
  }
  
  public function setFieldDelimiter($fieldDelimiter)
  {
    $this->fieldDelimiter = $fieldDelimiter;
  }
  
  public function getFieldDelimiter()
  {
    return $this->fieldDelimiter;
  }
  
  public function setModelExtractOptions(ModelExtractOptions $modelExtractOptions)
  {
    $this->modelExtractOptions = $modelExtractOptions;
  }
  
  public function getModelExtractOptions()
  {
    return $this->modelExtractOptions;
  }
  
  public function setPrintHeader($printHeader)
  {
    $this->printHeader = $printHeader;
  }
  
  public function getPrintHeader()
  {
    return $this->printHeader;
  }
  
  public function setSourceModel(ModelReference $sourceModel)
  {
    $this->sourceModel = $sourceModel;
  }
  
  public function getSourceModel()
  {
    return $this->sourceModel;
  }
  
  public function setSourceTable(TableReference $sourceTable)
  {
    $this->sourceTable = $sourceTable;
  }
  
  public function getSourceTable()
  {
    return $this->sourceTable;
  }
  
  public function setUseAvroLogicalTypes($useAvroLogicalTypes)
  {
    $this->useAvroLogicalTypes = $useAvroLogicalTypes;
  }
  
  public function getUseAvroLogicalTypes()
  {
    return $this->useAvroLogicalTypes;
  }
}


class_alias(JobConfigurationExtract::class, 'Google_Service_Bigquery_JobConfigurationExtract');
