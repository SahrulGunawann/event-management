<?php


namespace Google\Service\CloudNaturalLanguage;

class XPSFileSpec extends \Google\Model
{
  public const FILE_FORMAT_FILE_FORMAT_UNKNOWN = 'FILE_FORMAT_UNKNOWN';
  
  public const FILE_FORMAT_FILE_FORMAT_SSTABLE = 'FILE_FORMAT_SSTABLE';
  
  public const FILE_FORMAT_FILE_FORMAT_TRANSLATION_RKV = 'FILE_FORMAT_TRANSLATION_RKV';
  public const FILE_FORMAT_FILE_FORMAT_RECORDIO = 'FILE_FORMAT_RECORDIO';
  
  public const FILE_FORMAT_FILE_FORMAT_RAW_CSV = 'FILE_FORMAT_RAW_CSV';
  public const FILE_FORMAT_FILE_FORMAT_RAW_CAPACITOR = 'FILE_FORMAT_RAW_CAPACITOR';
  
  public $directoryPath;
  
  public $fileFormat;
  
  public $fileSpec;
  
  public $singleFilePath;

  
  public function setDirectoryPath($directoryPath)
  {
    $this->directoryPath = $directoryPath;
  }
  
  public function getDirectoryPath()
  {
    return $this->directoryPath;
  }
  
  public function setFileFormat($fileFormat)
  {
    $this->fileFormat = $fileFormat;
  }
  
  public function getFileFormat()
  {
    return $this->fileFormat;
  }
  
  public function setFileSpec($fileSpec)
  {
    $this->fileSpec = $fileSpec;
  }
  
  public function getFileSpec()
  {
    return $this->fileSpec;
  }
  
  public function setSingleFilePath($singleFilePath)
  {
    $this->singleFilePath = $singleFilePath;
  }
  
  public function getSingleFilePath()
  {
    return $this->singleFilePath;
  }
}


class_alias(XPSFileSpec::class, 'Google_Service_CloudNaturalLanguage_XPSFileSpec');
