<?php


namespace Google\Service\NetworkSecurity;

class SecurityProfileGroup extends \Google\Model
{
  
  public $createTime;
  
  public $customInterceptProfile;
  
  public $customMirroringProfile;
  
  public $dataPathId;
  
  public $description;
  
  public $etag;
  
  public $labels;
  
  public $name;
  
  public $threatPreventionProfile;
  
  public $updateTime;

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setCustomInterceptProfile($customInterceptProfile)
  {
    $this->customInterceptProfile = $customInterceptProfile;
  }
  
  public function getCustomInterceptProfile()
  {
    return $this->customInterceptProfile;
  }
  
  public function setCustomMirroringProfile($customMirroringProfile)
  {
    $this->customMirroringProfile = $customMirroringProfile;
  }
  
  public function getCustomMirroringProfile()
  {
    return $this->customMirroringProfile;
  }
  
  public function setDataPathId($dataPathId)
  {
    $this->dataPathId = $dataPathId;
  }
  
  public function getDataPathId()
  {
    return $this->dataPathId;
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
  
  public function setThreatPreventionProfile($threatPreventionProfile)
  {
    $this->threatPreventionProfile = $threatPreventionProfile;
  }
  
  public function getThreatPreventionProfile()
  {
    return $this->threatPreventionProfile;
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


class_alias(SecurityProfileGroup::class, 'Google_Service_NetworkSecurity_SecurityProfileGroup');
