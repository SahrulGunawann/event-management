<?php


namespace Google\Service\Digitalassetlinks;

class AndroidAppAsset extends \Google\Model
{
  protected $certificateType = CertificateInfo::class;
  protected $certificateDataType = '';
  
  public $packageName;

  
  public function setCertificate(CertificateInfo $certificate)
  {
    $this->certificate = $certificate;
  }
  
  public function getCertificate()
  {
    return $this->certificate;
  }
  
  public function setPackageName($packageName)
  {
    $this->packageName = $packageName;
  }
  
  public function getPackageName()
  {
    return $this->packageName;
  }
}


class_alias(AndroidAppAsset::class, 'Google_Service_Digitalassetlinks_AndroidAppAsset');
