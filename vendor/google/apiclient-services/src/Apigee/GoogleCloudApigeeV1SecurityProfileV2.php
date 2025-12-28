<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1SecurityProfileV2 extends \Google\Model
{
  
  public const RISK_ASSESSMENT_TYPE_RISK_ASSESSMENT_TYPE_UNSPECIFIED = 'RISK_ASSESSMENT_TYPE_UNSPECIFIED';
  
  public const RISK_ASSESSMENT_TYPE_APIGEE = 'APIGEE';
  
  public const RISK_ASSESSMENT_TYPE_API_HUB = 'API_HUB';
  
  public $createTime;
  
  public $description;
  
  public $googleDefined;
  
  public $name;
  protected $profileAssessmentConfigsType = GoogleCloudApigeeV1SecurityProfileV2ProfileAssessmentConfig::class;
  protected $profileAssessmentConfigsDataType = 'map';
  
  public $riskAssessmentType;
  
  public $updateTime;

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setGoogleDefined($googleDefined)
  {
    $this->googleDefined = $googleDefined;
  }
  
  public function getGoogleDefined()
  {
    return $this->googleDefined;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setProfileAssessmentConfigs($profileAssessmentConfigs)
  {
    $this->profileAssessmentConfigs = $profileAssessmentConfigs;
  }
  
  public function getProfileAssessmentConfigs()
  {
    return $this->profileAssessmentConfigs;
  }
  
  public function setRiskAssessmentType($riskAssessmentType)
  {
    $this->riskAssessmentType = $riskAssessmentType;
  }
  
  public function getRiskAssessmentType()
  {
    return $this->riskAssessmentType;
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


class_alias(GoogleCloudApigeeV1SecurityProfileV2::class, 'Google_Service_Apigee_GoogleCloudApigeeV1SecurityProfileV2');
