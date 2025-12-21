<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1Alias extends \Google\Model
{
  
  public const TYPE_ALIAS_TYPE_UNSPECIFIED = 'ALIAS_TYPE_UNSPECIFIED';
  
  public const TYPE_CERT = 'CERT';
  
  public const TYPE_KEY_CERT = 'KEY_CERT';
  
  public $alias;
  protected $certsInfoType = GoogleCloudApigeeV1Certificate::class;
  protected $certsInfoDataType = '';
  
  public $type;

  
  public function setAlias($alias)
  {
    $this->alias = $alias;
  }
  
  public function getAlias()
  {
    return $this->alias;
  }
  
  public function setCertsInfo(GoogleCloudApigeeV1Certificate $certsInfo)
  {
    $this->certsInfo = $certsInfo;
  }
  
  public function getCertsInfo()
  {
    return $this->certsInfo;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(GoogleCloudApigeeV1Alias::class, 'Google_Service_Apigee_GoogleCloudApigeeV1Alias');
