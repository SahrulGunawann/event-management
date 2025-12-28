<?php


namespace Google\Service\ArtifactRegistry;

class BatchDeleteVersionsMetadata extends \Google\Collection
{
  protected $collection_key = 'failedVersions';
  
  public $failedVersions;

  
  public function setFailedVersions($failedVersions)
  {
    $this->failedVersions = $failedVersions;
  }
  
  public function getFailedVersions()
  {
    return $this->failedVersions;
  }
}


class_alias(BatchDeleteVersionsMetadata::class, 'Google_Service_ArtifactRegistry_BatchDeleteVersionsMetadata');
