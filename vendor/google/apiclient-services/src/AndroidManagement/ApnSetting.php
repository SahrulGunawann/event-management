<?php


namespace Google\Service\AndroidManagement;

class ApnSetting extends \Google\Collection
{
  
  public const ALWAYS_ON_SETTING_ALWAYS_ON_SETTING_UNSPECIFIED = 'ALWAYS_ON_SETTING_UNSPECIFIED';
  
  public const ALWAYS_ON_SETTING_NOT_ALWAYS_ON = 'NOT_ALWAYS_ON';
  
  public const ALWAYS_ON_SETTING_ALWAYS_ON = 'ALWAYS_ON';
  
  public const AUTH_TYPE_AUTH_TYPE_UNSPECIFIED = 'AUTH_TYPE_UNSPECIFIED';
  
  public const AUTH_TYPE_NONE = 'NONE';
  
  public const AUTH_TYPE_PAP = 'PAP';
  
  public const AUTH_TYPE_CHAP = 'CHAP';
  
  public const AUTH_TYPE_PAP_OR_CHAP = 'PAP_OR_CHAP';
  
  public const MVNO_TYPE_MVNO_TYPE_UNSPECIFIED = 'MVNO_TYPE_UNSPECIFIED';
  
  public const MVNO_TYPE_GID = 'GID';
  
  public const MVNO_TYPE_ICCID = 'ICCID';
  
  public const MVNO_TYPE_IMSI = 'IMSI';
  
  public const MVNO_TYPE_SPN = 'SPN';
  
  public const PROTOCOL_PROTOCOL_UNSPECIFIED = 'PROTOCOL_UNSPECIFIED';
  
  public const PROTOCOL_IP = 'IP';
  
  public const PROTOCOL_IPV4V6 = 'IPV4V6';
  
  public const PROTOCOL_IPV6 = 'IPV6';
  
  public const PROTOCOL_NON_IP = 'NON_IP';
  
  public const PROTOCOL_PPP = 'PPP';
  
  public const PROTOCOL_UNSTRUCTURED = 'UNSTRUCTURED';
  
  public const ROAMING_PROTOCOL_PROTOCOL_UNSPECIFIED = 'PROTOCOL_UNSPECIFIED';
  
  public const ROAMING_PROTOCOL_IP = 'IP';
  
  public const ROAMING_PROTOCOL_IPV4V6 = 'IPV4V6';
  
  public const ROAMING_PROTOCOL_IPV6 = 'IPV6';
  
  public const ROAMING_PROTOCOL_NON_IP = 'NON_IP';
  
  public const ROAMING_PROTOCOL_PPP = 'PPP';
  
  public const ROAMING_PROTOCOL_UNSTRUCTURED = 'UNSTRUCTURED';
  protected $collection_key = 'networkTypes';
  
  public $alwaysOnSetting;
  
  public $apn;
  
  public $apnTypes;
  
  public $authType;
  
  public $carrierId;
  
  public $displayName;
  
  public $mmsProxyAddress;
  
  public $mmsProxyPort;
  
  public $mmsc;
  
  public $mtuV4;
  
  public $mtuV6;
  
  public $mvnoType;
  
  public $networkTypes;
  
  public $numericOperatorId;
  
  public $password;
  
  public $protocol;
  
  public $proxyAddress;
  
  public $proxyPort;
  
  public $roamingProtocol;
  
  public $username;

  
  public function setAlwaysOnSetting($alwaysOnSetting)
  {
    $this->alwaysOnSetting = $alwaysOnSetting;
  }
  
  public function getAlwaysOnSetting()
  {
    return $this->alwaysOnSetting;
  }
  
  public function setApn($apn)
  {
    $this->apn = $apn;
  }
  
  public function getApn()
  {
    return $this->apn;
  }
  
  public function setApnTypes($apnTypes)
  {
    $this->apnTypes = $apnTypes;
  }
  
  public function getApnTypes()
  {
    return $this->apnTypes;
  }
  
  public function setAuthType($authType)
  {
    $this->authType = $authType;
  }
  
  public function getAuthType()
  {
    return $this->authType;
  }
  
  public function setCarrierId($carrierId)
  {
    $this->carrierId = $carrierId;
  }
  
  public function getCarrierId()
  {
    return $this->carrierId;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setMmsProxyAddress($mmsProxyAddress)
  {
    $this->mmsProxyAddress = $mmsProxyAddress;
  }
  
  public function getMmsProxyAddress()
  {
    return $this->mmsProxyAddress;
  }
  
  public function setMmsProxyPort($mmsProxyPort)
  {
    $this->mmsProxyPort = $mmsProxyPort;
  }
  
  public function getMmsProxyPort()
  {
    return $this->mmsProxyPort;
  }
  
  public function setMmsc($mmsc)
  {
    $this->mmsc = $mmsc;
  }
  
  public function getMmsc()
  {
    return $this->mmsc;
  }
  
  public function setMtuV4($mtuV4)
  {
    $this->mtuV4 = $mtuV4;
  }
  
  public function getMtuV4()
  {
    return $this->mtuV4;
  }
  
  public function setMtuV6($mtuV6)
  {
    $this->mtuV6 = $mtuV6;
  }
  
  public function getMtuV6()
  {
    return $this->mtuV6;
  }
  
  public function setMvnoType($mvnoType)
  {
    $this->mvnoType = $mvnoType;
  }
  
  public function getMvnoType()
  {
    return $this->mvnoType;
  }
  
  public function setNetworkTypes($networkTypes)
  {
    $this->networkTypes = $networkTypes;
  }
  
  public function getNetworkTypes()
  {
    return $this->networkTypes;
  }
  
  public function setNumericOperatorId($numericOperatorId)
  {
    $this->numericOperatorId = $numericOperatorId;
  }
  
  public function getNumericOperatorId()
  {
    return $this->numericOperatorId;
  }
  
  public function setPassword($password)
  {
    $this->password = $password;
  }
  
  public function getPassword()
  {
    return $this->password;
  }
  
  public function setProtocol($protocol)
  {
    $this->protocol = $protocol;
  }
  
  public function getProtocol()
  {
    return $this->protocol;
  }
  
  public function setProxyAddress($proxyAddress)
  {
    $this->proxyAddress = $proxyAddress;
  }
  
  public function getProxyAddress()
  {
    return $this->proxyAddress;
  }
  
  public function setProxyPort($proxyPort)
  {
    $this->proxyPort = $proxyPort;
  }
  
  public function getProxyPort()
  {
    return $this->proxyPort;
  }
  
  public function setRoamingProtocol($roamingProtocol)
  {
    $this->roamingProtocol = $roamingProtocol;
  }
  
  public function getRoamingProtocol()
  {
    return $this->roamingProtocol;
  }
  
  public function setUsername($username)
  {
    $this->username = $username;
  }
  
  public function getUsername()
  {
    return $this->username;
  }
}


class_alias(ApnSetting::class, 'Google_Service_AndroidManagement_ApnSetting');
