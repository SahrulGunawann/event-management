<?php


namespace Google\Service\DataprocMetastore;

class GoogleCloudMetastoreV2Backup extends \Google\Collection
{
  protected $collection_key = 'restoringServices';
  
  public $createTime;
  
  public $description;
  
  public $endTime;
  
  public $name;
  
  public $restoringServices;
  protected $serviceRevisionType = GoogleCloudMetastoreV2Service::class;
  protected $serviceRevisionDataType = '';
  
  public $state;

  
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
  
  public function setEndTime($endTime)
  {
    $this->endTime = $endTime;
  }
  
  public function getEndTime()
  {
    return $this->endTime;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setRestoringServices($restoringServices)
  {
    $this->restoringServices = $restoringServices;
  }
  
  public function getRestoringServices()
  {
    return $this->restoringServices;
  }
  
  public function setServiceRevision(GoogleCloudMetastoreV2Service $serviceRevision)
  {
    $this->serviceRevision = $serviceRevision;
  }
  
  public function getServiceRevision()
  {
    return $this->serviceRevision;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
}


class_alias(GoogleCloudMetastoreV2Backup::class, 'Google_Service_DataprocMetastore_GoogleCloudMetastoreV2Backup');
