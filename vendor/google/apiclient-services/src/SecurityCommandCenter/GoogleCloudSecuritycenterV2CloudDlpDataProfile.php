<?php


namespace Google\Service\SecurityCommandCenter;

class GoogleCloudSecuritycenterV2CloudDlpDataProfile extends \Google\Collection
{
  
  public const PARENT_TYPE_PARENT_TYPE_UNSPECIFIED = 'PARENT_TYPE_UNSPECIFIED';
  
  public const PARENT_TYPE_ORGANIZATION = 'ORGANIZATION';
  
  public const PARENT_TYPE_PROJECT = 'PROJECT';
  protected $collection_key = 'infoTypes';
  
  public $dataProfile;
  protected $infoTypesType = GoogleCloudSecuritycenterV2InfoType::class;
  protected $infoTypesDataType = 'array';
  
  public $parentType;

  
  public function setDataProfile($dataProfile)
  {
    $this->dataProfile = $dataProfile;
  }
  
  public function getDataProfile()
  {
    return $this->dataProfile;
  }
  
  public function setInfoTypes($infoTypes)
  {
    $this->infoTypes = $infoTypes;
  }
  
  public function getInfoTypes()
  {
    return $this->infoTypes;
  }
  
  public function setParentType($parentType)
  {
    $this->parentType = $parentType;
  }
  
  public function getParentType()
  {
    return $this->parentType;
  }
}


class_alias(GoogleCloudSecuritycenterV2CloudDlpDataProfile::class, 'Google_Service_SecurityCommandCenter_GoogleCloudSecuritycenterV2CloudDlpDataProfile');
