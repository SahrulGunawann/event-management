<?php


namespace Google\Service\NetworkSecurity;

class SecurityProfile extends \Google\Model
{
  
  public const TYPE_PROFILE_TYPE_UNSPECIFIED = 'PROFILE_TYPE_UNSPECIFIED';
  
  public const TYPE_THREAT_PREVENTION = 'THREAT_PREVENTION';
  
  public const TYPE_CUSTOM_MIRRORING = 'CUSTOM_MIRRORING';
  
  public const TYPE_CUSTOM_INTERCEPT = 'CUSTOM_INTERCEPT';
  
  public $createTime;
  protected $customInterceptProfileType = CustomInterceptProfile::class;
  protected $customInterceptProfileDataType = '';
  protected $customMirroringProfileType = CustomMirroringProfile::class;
  protected $customMirroringProfileDataType = '';
  
  public $description;
  
  public $etag;
  
  public $labels;
  
  public $name;
  protected $threatPreventionProfileType = ThreatPreventionProfile::class;
  protected $threatPreventionProfileDataType = '';
  
  public $type;
  
  public $updateTime;

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setCustomInterceptProfile(CustomInterceptProfile $customInterceptProfile)
  {
    $this->customInterceptProfile = $customInterceptProfile;
  }
  
  public function getCustomInterceptProfile()
  {
    return $this->customInterceptProfile;
  }
  
  public function setCustomMirroringProfile(CustomMirroringProfile $customMirroringProfile)
  {
    $this->customMirroringProfile = $customMirroringProfile;
  }
  
  public function getCustomMirroringProfile()
  {
    return $this->customMirroringProfile;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setThreatPreventionProfile(ThreatPreventionProfile $threatPreventionProfile)
  {
    $this->threatPreventionProfile = $threatPreventionProfile;
  }
  
  public function getThreatPreventionProfile()
  {
    return $this->threatPreventionProfile;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
}


class_alias(SecurityProfile::class, 'Google_Service_NetworkSecurity_SecurityProfile');
