<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1SecurityProfileV2ProfileAssessmentConfig extends \Google\Model
{
  
  public const WEIGHT_WEIGHT_UNSPECIFIED = 'WEIGHT_UNSPECIFIED';
  
  public const WEIGHT_MINOR = 'MINOR';
  
  public const WEIGHT_MODERATE = 'MODERATE';
  
  public const WEIGHT_MAJOR = 'MAJOR';
  protected $includeType = GoogleCloudApigeeV1SecurityProfileV2ProfileAssessmentConfigApiHubGatewayTypeArray::class;
  protected $includeDataType = '';
  
  public $weight;

  
  public function setInclude(GoogleCloudApigeeV1SecurityProfileV2ProfileAssessmentConfigApiHubGatewayTypeArray $include)
  {
    $this->include = $include;
  }
  
  public function getInclude()
  {
    return $this->include;
  }
  
  public function setWeight($weight)
  {
    $this->weight = $weight;
  }
  
  public function getWeight()
  {
    return $this->weight;
  }
}


class_alias(GoogleCloudApigeeV1SecurityProfileV2ProfileAssessmentConfig::class, 'Google_Service_Apigee_GoogleCloudApigeeV1SecurityProfileV2ProfileAssessmentConfig');
