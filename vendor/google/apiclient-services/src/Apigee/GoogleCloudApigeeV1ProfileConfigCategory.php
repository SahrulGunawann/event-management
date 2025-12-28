<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1ProfileConfigCategory extends \Google\Model
{
  protected $abuseType = GoogleCloudApigeeV1ProfileConfigAbuse::class;
  protected $abuseDataType = '';
  protected $authorizationType = GoogleCloudApigeeV1ProfileConfigAuthorization::class;
  protected $authorizationDataType = '';
  protected $corsType = GoogleCloudApigeeV1ProfileConfigCORS::class;
  protected $corsDataType = '';
  protected $mediationType = GoogleCloudApigeeV1ProfileConfigMediation::class;
  protected $mediationDataType = '';
  protected $mtlsType = GoogleCloudApigeeV1ProfileConfigMTLS::class;
  protected $mtlsDataType = '';
  protected $threatType = GoogleCloudApigeeV1ProfileConfigThreat::class;
  protected $threatDataType = '';

  
  public function setAbuse(GoogleCloudApigeeV1ProfileConfigAbuse $abuse)
  {
    $this->abuse = $abuse;
  }
  
  public function getAbuse()
  {
    return $this->abuse;
  }
  
  public function setAuthorization(GoogleCloudApigeeV1ProfileConfigAuthorization $authorization)
  {
    $this->authorization = $authorization;
  }
  
  public function getAuthorization()
  {
    return $this->authorization;
  }
  
  public function setCors(GoogleCloudApigeeV1ProfileConfigCORS $cors)
  {
    $this->cors = $cors;
  }
  
  public function getCors()
  {
    return $this->cors;
  }
  
  public function setMediation(GoogleCloudApigeeV1ProfileConfigMediation $mediation)
  {
    $this->mediation = $mediation;
  }
  
  public function getMediation()
  {
    return $this->mediation;
  }
  
  public function setMtls(GoogleCloudApigeeV1ProfileConfigMTLS $mtls)
  {
    $this->mtls = $mtls;
  }
  
  public function getMtls()
  {
    return $this->mtls;
  }
  
  public function setThreat(GoogleCloudApigeeV1ProfileConfigThreat $threat)
  {
    $this->threat = $threat;
  }
  
  public function getThreat()
  {
    return $this->threat;
  }
}


class_alias(GoogleCloudApigeeV1ProfileConfigCategory::class, 'Google_Service_Apigee_GoogleCloudApigeeV1ProfileConfigCategory');
