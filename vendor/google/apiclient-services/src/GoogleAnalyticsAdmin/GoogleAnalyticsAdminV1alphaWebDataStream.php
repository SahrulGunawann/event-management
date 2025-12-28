<?php


namespace Google\Service\GoogleAnalyticsAdmin;

class GoogleAnalyticsAdminV1alphaWebDataStream extends \Google\Model
{
  
  public $createTime;
  
  public $defaultUri;
  
  public $displayName;
  
  public $firebaseAppId;
  
  public $measurementId;
  
  public $name;
  
  public $updateTime;

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDefaultUri($defaultUri)
  {
    $this->defaultUri = $defaultUri;
  }
  
  public function getDefaultUri()
  {
    return $this->defaultUri;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setFirebaseAppId($firebaseAppId)
  {
    $this->firebaseAppId = $firebaseAppId;
  }
  
  public function getFirebaseAppId()
  {
    return $this->firebaseAppId;
  }
  
  public function setMeasurementId($measurementId)
  {
    $this->measurementId = $measurementId;
  }
  
  public function getMeasurementId()
  {
    return $this->measurementId;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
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


class_alias(GoogleAnalyticsAdminV1alphaWebDataStream::class, 'Google_Service_GoogleAnalyticsAdmin_GoogleAnalyticsAdminV1alphaWebDataStream');
