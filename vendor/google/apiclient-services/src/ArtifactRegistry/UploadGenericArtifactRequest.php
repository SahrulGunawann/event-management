<?php


namespace Google\Service\ArtifactRegistry;

class UploadGenericArtifactRequest extends \Google\Model
{
  
  public $filename;
  
  public $packageId;
  
  public $versionId;

  
  public function setFilename($filename)
  {
    $this->filename = $filename;
  }
  
  public function getFilename()
  {
    return $this->filename;
  }
  
  public function setPackageId($packageId)
  {
    $this->packageId = $packageId;
  }
  
  public function getPackageId()
  {
    return $this->packageId;
  }
  
  public function setVersionId($versionId)
  {
    $this->versionId = $versionId;
  }
  
  public function getVersionId()
  {
    return $this->versionId;
  }
}


class_alias(UploadGenericArtifactRequest::class, 'Google_Service_ArtifactRegistry_UploadGenericArtifactRequest');
