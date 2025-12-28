<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2CloudStorageRegexFileSet extends \Google\Collection
{
  protected $collection_key = 'includeRegex';
  
  public $bucketName;
  
  public $excludeRegex;
  
  public $includeRegex;

  
  public function setBucketName($bucketName)
  {
    $this->bucketName = $bucketName;
  }
  
  public function getBucketName()
  {
    return $this->bucketName;
  }
  
  public function setExcludeRegex($excludeRegex)
  {
    $this->excludeRegex = $excludeRegex;
  }
  
  public function getExcludeRegex()
  {
    return $this->excludeRegex;
  }
  
  public function setIncludeRegex($includeRegex)
  {
    $this->includeRegex = $includeRegex;
  }
  
  public function getIncludeRegex()
  {
    return $this->includeRegex;
  }
}


class_alias(GooglePrivacyDlpV2CloudStorageRegexFileSet::class, 'Google_Service_DLP_GooglePrivacyDlpV2CloudStorageRegexFileSet');
