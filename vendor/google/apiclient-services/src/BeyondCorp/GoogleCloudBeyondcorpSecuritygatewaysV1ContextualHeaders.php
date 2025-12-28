<?php


namespace Google\Service\BeyondCorp;

class GoogleCloudBeyondcorpSecuritygatewaysV1ContextualHeaders extends \Google\Model
{
  
  public const OUTPUT_TYPE_OUTPUT_TYPE_UNSPECIFIED = 'OUTPUT_TYPE_UNSPECIFIED';
  
  public const OUTPUT_TYPE_PROTOBUF = 'PROTOBUF';
  
  public const OUTPUT_TYPE_JSON = 'JSON';
  
  public const OUTPUT_TYPE_NONE = 'NONE';
  protected $deviceInfoType = GoogleCloudBeyondcorpSecuritygatewaysV1ContextualHeadersDelegatedDeviceInfo::class;
  protected $deviceInfoDataType = '';
  protected $groupInfoType = GoogleCloudBeyondcorpSecuritygatewaysV1ContextualHeadersDelegatedGroupInfo::class;
  protected $groupInfoDataType = '';
  
  public $outputType;
  protected $userInfoType = GoogleCloudBeyondcorpSecuritygatewaysV1ContextualHeadersDelegatedUserInfo::class;
  protected $userInfoDataType = '';

  
  public function setDeviceInfo(GoogleCloudBeyondcorpSecuritygatewaysV1ContextualHeadersDelegatedDeviceInfo $deviceInfo)
  {
    $this->deviceInfo = $deviceInfo;
  }
  
  public function getDeviceInfo()
  {
    return $this->deviceInfo;
  }
  
  public function setGroupInfo(GoogleCloudBeyondcorpSecuritygatewaysV1ContextualHeadersDelegatedGroupInfo $groupInfo)
  {
    $this->groupInfo = $groupInfo;
  }
  
  public function getGroupInfo()
  {
    return $this->groupInfo;
  }
  
  public function setOutputType($outputType)
  {
    $this->outputType = $outputType;
  }
  
  public function getOutputType()
  {
    return $this->outputType;
  }
  
  public function setUserInfo(GoogleCloudBeyondcorpSecuritygatewaysV1ContextualHeadersDelegatedUserInfo $userInfo)
  {
    $this->userInfo = $userInfo;
  }
  
  public function getUserInfo()
  {
    return $this->userInfo;
  }
}


class_alias(GoogleCloudBeyondcorpSecuritygatewaysV1ContextualHeaders::class, 'Google_Service_BeyondCorp_GoogleCloudBeyondcorpSecuritygatewaysV1ContextualHeaders');
