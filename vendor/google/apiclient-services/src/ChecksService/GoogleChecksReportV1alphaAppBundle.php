<?php


namespace Google\Service\ChecksService;

class GoogleChecksReportV1alphaAppBundle extends \Google\Model
{
  
  public const RELEASE_TYPE_APP_BUNDLE_RELEASE_TYPE_UNSPECIFIED = 'APP_BUNDLE_RELEASE_TYPE_UNSPECIFIED';
  
  public const RELEASE_TYPE_PUBLIC = 'PUBLIC';
  
  public const RELEASE_TYPE_PRE_RELEASE = 'PRE_RELEASE';
  
  public $bundleId;
  
  public $codeReferenceId;
  
  public $releaseType;
  
  public $version;
  
  public $versionId;

  
  public function setBundleId($bundleId)
  {
    $this->bundleId = $bundleId;
  }
  
  public function getBundleId()
  {
    return $this->bundleId;
  }
  
  public function setCodeReferenceId($codeReferenceId)
  {
    $this->codeReferenceId = $codeReferenceId;
  }
  
  public function getCodeReferenceId()
  {
    return $this->codeReferenceId;
  }
  
  public function setReleaseType($releaseType)
  {
    $this->releaseType = $releaseType;
  }
  
  public function getReleaseType()
  {
    return $this->releaseType;
  }
  
  public function setVersion($version)
  {
    $this->version = $version;
  }
  
  public function getVersion()
  {
    return $this->version;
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


class_alias(GoogleChecksReportV1alphaAppBundle::class, 'Google_Service_ChecksService_GoogleChecksReportV1alphaAppBundle');
