<?php


namespace Google\Service\DataManager;

class EncryptionInfo extends \Google\Model
{
  protected $awsWrappedKeyInfoType = AwsWrappedKeyInfo::class;
  protected $awsWrappedKeyInfoDataType = '';
  protected $gcpWrappedKeyInfoType = GcpWrappedKeyInfo::class;
  protected $gcpWrappedKeyInfoDataType = '';

  
  public function setAwsWrappedKeyInfo(AwsWrappedKeyInfo $awsWrappedKeyInfo)
  {
    $this->awsWrappedKeyInfo = $awsWrappedKeyInfo;
  }
  
  public function getAwsWrappedKeyInfo()
  {
    return $this->awsWrappedKeyInfo;
  }
  
  public function setGcpWrappedKeyInfo(GcpWrappedKeyInfo $gcpWrappedKeyInfo)
  {
    $this->gcpWrappedKeyInfo = $gcpWrappedKeyInfo;
  }
  
  public function getGcpWrappedKeyInfo()
  {
    return $this->gcpWrappedKeyInfo;
  }
}


class_alias(EncryptionInfo::class, 'Google_Service_DataManager_EncryptionInfo');
