<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1MetadataJob extends \Google\Model
{
  
  public const TYPE_TYPE_UNSPECIFIED = 'TYPE_UNSPECIFIED';
  
  public const TYPE_IMPORT = 'IMPORT';
  
  public const TYPE_EXPORT = 'EXPORT';
  
  public $createTime;
  protected $exportResultType = GoogleCloudDataplexV1MetadataJobExportJobResult::class;
  protected $exportResultDataType = '';
  protected $exportSpecType = GoogleCloudDataplexV1MetadataJobExportJobSpec::class;
  protected $exportSpecDataType = '';
  protected $importResultType = GoogleCloudDataplexV1MetadataJobImportJobResult::class;
  protected $importResultDataType = '';
  protected $importSpecType = GoogleCloudDataplexV1MetadataJobImportJobSpec::class;
  protected $importSpecDataType = '';
  
  public $labels;
  
  public $name;
  protected $statusType = GoogleCloudDataplexV1MetadataJobStatus::class;
  protected $statusDataType = '';
  
  public $type;
  
  public $uid;
  
  public $updateTime;

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setExportResult(GoogleCloudDataplexV1MetadataJobExportJobResult $exportResult)
  {
    $this->exportResult = $exportResult;
  }
  
  public function getExportResult()
  {
    return $this->exportResult;
  }
  
  public function setExportSpec(GoogleCloudDataplexV1MetadataJobExportJobSpec $exportSpec)
  {
    $this->exportSpec = $exportSpec;
  }
  
  public function getExportSpec()
  {
    return $this->exportSpec;
  }
  
  public function setImportResult(GoogleCloudDataplexV1MetadataJobImportJobResult $importResult)
  {
    $this->importResult = $importResult;
  }
  
  public function getImportResult()
  {
    return $this->importResult;
  }
  
  public function setImportSpec(GoogleCloudDataplexV1MetadataJobImportJobSpec $importSpec)
  {
    $this->importSpec = $importSpec;
  }
  
  public function getImportSpec()
  {
    return $this->importSpec;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setStatus(GoogleCloudDataplexV1MetadataJobStatus $status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
  
  public function setUid($uid)
  {
    $this->uid = $uid;
  }
  
  public function getUid()
  {
    return $this->uid;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
}


class_alias(GoogleCloudDataplexV1MetadataJob::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1MetadataJob');
