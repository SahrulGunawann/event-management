<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2CloudStorageRegex extends \Google\Model
{
  
  public $bucketNameRegex;
  
  public $projectIdRegex;

  
  public function setBucketNameRegex($bucketNameRegex)
  {
    $this->bucketNameRegex = $bucketNameRegex;
  }
  
  public function getBucketNameRegex()
  {
    return $this->bucketNameRegex;
  }
  
  public function setProjectIdRegex($projectIdRegex)
  {
    $this->projectIdRegex = $projectIdRegex;
  }
  
  public function getProjectIdRegex()
  {
    return $this->projectIdRegex;
  }
}


class_alias(GooglePrivacyDlpV2CloudStorageRegex::class, 'Google_Service_DLP_GooglePrivacyDlpV2CloudStorageRegex');
