<?php


namespace Google\Service\CloudAsset;

class GoogleCloudOrgpolicyV1Policy extends \Google\Model
{
  protected $booleanPolicyType = GoogleCloudOrgpolicyV1BooleanPolicy::class;
  protected $booleanPolicyDataType = '';
  
  public $constraint;
  
  public $etag;
  protected $listPolicyType = GoogleCloudOrgpolicyV1ListPolicy::class;
  protected $listPolicyDataType = '';
  protected $restoreDefaultType = GoogleCloudOrgpolicyV1RestoreDefault::class;
  protected $restoreDefaultDataType = '';
  
  public $updateTime;
  
  public $version;

  
  public function setBooleanPolicy(GoogleCloudOrgpolicyV1BooleanPolicy $booleanPolicy)
  {
    $this->booleanPolicy = $booleanPolicy;
  }
  
  public function getBooleanPolicy()
  {
    return $this->booleanPolicy;
  }
  
  public function setConstraint($constraint)
  {
    $this->constraint = $constraint;
  }
  
  public function getConstraint()
  {
    return $this->constraint;
  }
  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
  }
  
  public function setListPolicy(GoogleCloudOrgpolicyV1ListPolicy $listPolicy)
  {
    $this->listPolicy = $listPolicy;
  }
  
  public function getListPolicy()
  {
    return $this->listPolicy;
  }
  
  public function setRestoreDefault(GoogleCloudOrgpolicyV1RestoreDefault $restoreDefault)
  {
    $this->restoreDefault = $restoreDefault;
  }
  
  public function getRestoreDefault()
  {
    return $this->restoreDefault;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
  
  public function setVersion($version)
  {
    $this->version = $version;
  }
  
  public function getVersion()
  {
    return $this->version;
  }
}


class_alias(GoogleCloudOrgpolicyV1Policy::class, 'Google_Service_CloudAsset_GoogleCloudOrgpolicyV1Policy');
