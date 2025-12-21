<?php


namespace Google\Service\DataLabeling;

class GoogleCloudDatalabelingV1beta1Dataset extends \Google\Collection
{
  protected $collection_key = 'inputConfigs';
  
  public $blockingResources;
  
  public $createTime;
  
  public $dataItemCount;
  
  public $description;
  
  public $displayName;
  protected $inputConfigsType = GoogleCloudDatalabelingV1beta1InputConfig::class;
  protected $inputConfigsDataType = 'array';
  
  public $lastMigrateTime;
  
  public $name;

  
  public function setBlockingResources($blockingResources)
  {
    $this->blockingResources = $blockingResources;
  }
  
  public function getBlockingResources()
  {
    return $this->blockingResources;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDataItemCount($dataItemCount)
  {
    $this->dataItemCount = $dataItemCount;
  }
  
  public function getDataItemCount()
  {
    return $this->dataItemCount;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setInputConfigs($inputConfigs)
  {
    $this->inputConfigs = $inputConfigs;
  }
  
  public function getInputConfigs()
  {
    return $this->inputConfigs;
  }
  
  public function setLastMigrateTime($lastMigrateTime)
  {
    $this->lastMigrateTime = $lastMigrateTime;
  }
  
  public function getLastMigrateTime()
  {
    return $this->lastMigrateTime;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(GoogleCloudDatalabelingV1beta1Dataset::class, 'Google_Service_DataLabeling_GoogleCloudDatalabelingV1beta1Dataset');
