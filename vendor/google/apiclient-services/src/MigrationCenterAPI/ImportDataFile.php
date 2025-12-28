<?php


namespace Google\Service\MigrationCenterAPI;

class ImportDataFile extends \Google\Model
{
  
  public const FORMAT_IMPORT_JOB_FORMAT_UNSPECIFIED = 'IMPORT_JOB_FORMAT_UNSPECIFIED';
  
  public const FORMAT_IMPORT_JOB_FORMAT_RVTOOLS_XLSX = 'IMPORT_JOB_FORMAT_RVTOOLS_XLSX';
  
  public const FORMAT_IMPORT_JOB_FORMAT_RVTOOLS_CSV = 'IMPORT_JOB_FORMAT_RVTOOLS_CSV';
  
  public const FORMAT_IMPORT_JOB_FORMAT_EXPORTED_AWS_CSV = 'IMPORT_JOB_FORMAT_EXPORTED_AWS_CSV';
  
  public const FORMAT_IMPORT_JOB_FORMAT_EXPORTED_AZURE_CSV = 'IMPORT_JOB_FORMAT_EXPORTED_AZURE_CSV';
  
  public const FORMAT_IMPORT_JOB_FORMAT_STRATOZONE_CSV = 'IMPORT_JOB_FORMAT_STRATOZONE_CSV';
  
  public const FORMAT_IMPORT_JOB_FORMAT_DATABASE_ZIP = 'IMPORT_JOB_FORMAT_DATABASE_ZIP';
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_CREATING = 'CREATING';
  
  public const STATE_ACTIVE = 'ACTIVE';
  
  public $createTime;
  
  public $displayName;
  
  public $format;
  
  public $name;
  
  public $state;
  protected $uploadFileInfoType = UploadFileInfo::class;
  protected $uploadFileInfoDataType = '';

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setFormat($format)
  {
    $this->format = $format;
  }
  
  public function getFormat()
  {
    return $this->format;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setUploadFileInfo(UploadFileInfo $uploadFileInfo)
  {
    $this->uploadFileInfo = $uploadFileInfo;
  }
  
  public function getUploadFileInfo()
  {
    return $this->uploadFileInfo;
  }
}


class_alias(ImportDataFile::class, 'Google_Service_MigrationCenterAPI_ImportDataFile');
