<?php


namespace Google\Service\Testing;

class ApkDetail extends \Google\Model
{
  protected $apkManifestType = ApkManifest::class;
  protected $apkManifestDataType = '';

  
  public function setApkManifest(ApkManifest $apkManifest)
  {
    $this->apkManifest = $apkManifest;
  }
  
  public function getApkManifest()
  {
    return $this->apkManifest;
  }
}


class_alias(ApkDetail::class, 'Google_Service_Testing_ApkDetail');
