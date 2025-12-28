<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1ApiCategoryData extends \Google\Model
{
  
  public $id;
  
  public $name;
  
  public $siteId;
  
  public $updateTime;

  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setSiteId($siteId)
  {
    $this->siteId = $siteId;
  }
  
  public function getSiteId()
  {
    return $this->siteId;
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


class_alias(GoogleCloudApigeeV1ApiCategoryData::class, 'Google_Service_Apigee_GoogleCloudApigeeV1ApiCategoryData');
