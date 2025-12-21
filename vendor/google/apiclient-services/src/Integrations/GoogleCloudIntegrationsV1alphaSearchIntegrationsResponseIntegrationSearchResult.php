<?php


namespace Google\Service\Integrations;

class GoogleCloudIntegrationsV1alphaSearchIntegrationsResponseIntegrationSearchResult extends \Google\Model
{
  
  public const STATUS_INTEGRATION_STATE_UNSPECIFIED = 'INTEGRATION_STATE_UNSPECIFIED';
  
  public const STATUS_DRAFT = 'DRAFT';
  
  public const STATUS_ACTIVE = 'ACTIVE';
  
  public const STATUS_ARCHIVED = 'ARCHIVED';
  
  public const STATUS_SNAPSHOT = 'SNAPSHOT';
  
  public $createTime;
  
  public $creator;
  
  public $description;
  
  public $id;
  
  public $name;
  
  public $region;
  
  public $status;
  
  public $version;

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setCreator($creator)
  {
    $this->creator = $creator;
  }
  
  public function getCreator()
  {
    return $this->creator;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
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
  
  public function setRegion($region)
  {
    $this->region = $region;
  }
  
  public function getRegion()
  {
    return $this->region;
  }
  
  public function setStatus($status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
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


class_alias(GoogleCloudIntegrationsV1alphaSearchIntegrationsResponseIntegrationSearchResult::class, 'Google_Service_Integrations_GoogleCloudIntegrationsV1alphaSearchIntegrationsResponseIntegrationSearchResult');
