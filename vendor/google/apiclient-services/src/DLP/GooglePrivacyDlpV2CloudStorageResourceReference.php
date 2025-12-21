<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2CloudStorageResourceReference extends \Google\Model
{
  
  public $bucketName;
  
  public $projectId;

  
  public function setBucketName($bucketName)
  {
    $this->bucketName = $bucketName;
  }
  
  public function getBucketName()
  {
    return $this->bucketName;
  }
  
  public function setProjectId($projectId)
  {
    $this->projectId = $projectId;
  }
  
  public function getProjectId()
  {
    return $this->projectId;
  }
}


class_alias(GooglePrivacyDlpV2CloudStorageResourceReference::class, 'Google_Service_DLP_GooglePrivacyDlpV2CloudStorageResourceReference');
