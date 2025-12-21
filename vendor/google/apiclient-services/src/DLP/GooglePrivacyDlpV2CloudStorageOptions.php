<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2CloudStorageOptions extends \Google\Collection
{
  
  public const SAMPLE_METHOD_SAMPLE_METHOD_UNSPECIFIED = 'SAMPLE_METHOD_UNSPECIFIED';
  
  public const SAMPLE_METHOD_TOP = 'TOP';
  
  public const SAMPLE_METHOD_RANDOM_START = 'RANDOM_START';
  protected $collection_key = 'fileTypes';
  
  public $bytesLimitPerFile;
  
  public $bytesLimitPerFilePercent;
  protected $fileSetType = GooglePrivacyDlpV2FileSet::class;
  protected $fileSetDataType = '';
  
  public $fileTypes;
  
  public $filesLimitPercent;
  
  public $sampleMethod;

  
  public function setBytesLimitPerFile($bytesLimitPerFile)
  {
    $this->bytesLimitPerFile = $bytesLimitPerFile;
  }
  
  public function getBytesLimitPerFile()
  {
    return $this->bytesLimitPerFile;
  }
  
  public function setBytesLimitPerFilePercent($bytesLimitPerFilePercent)
  {
    $this->bytesLimitPerFilePercent = $bytesLimitPerFilePercent;
  }
  
  public function getBytesLimitPerFilePercent()
  {
    return $this->bytesLimitPerFilePercent;
  }
  
  public function setFileSet(GooglePrivacyDlpV2FileSet $fileSet)
  {
    $this->fileSet = $fileSet;
  }
  
  public function getFileSet()
  {
    return $this->fileSet;
  }
  
  public function setFileTypes($fileTypes)
  {
    $this->fileTypes = $fileTypes;
  }
  
  public function getFileTypes()
  {
    return $this->fileTypes;
  }
  
  public function setFilesLimitPercent($filesLimitPercent)
  {
    $this->filesLimitPercent = $filesLimitPercent;
  }
  
  public function getFilesLimitPercent()
  {
    return $this->filesLimitPercent;
  }
  
  public function setSampleMethod($sampleMethod)
  {
    $this->sampleMethod = $sampleMethod;
  }
  
  public function getSampleMethod()
  {
    return $this->sampleMethod;
  }
}


class_alias(GooglePrivacyDlpV2CloudStorageOptions::class, 'Google_Service_DLP_GooglePrivacyDlpV2CloudStorageOptions');
