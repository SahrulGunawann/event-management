<?php


namespace Google\Service\MigrationCenterAPI;

class Relation extends \Google\Model
{
  
  public const TYPE_TYPE_UNSPECIFIED = 'TYPE_UNSPECIFIED';
  
  public const TYPE_LOGICAL_DATABASE = 'LOGICAL_DATABASE';
  
  public const TYPE_DATABASE_DEPLOYMENT_HOSTING_SERVER = 'DATABASE_DEPLOYMENT_HOSTING_SERVER';
  
  public $createTime;
  
  public $dstAsset;
  
  public $name;
  
  public $srcAsset;
  
  public $type;

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDstAsset($dstAsset)
  {
    $this->dstAsset = $dstAsset;
  }
  
  public function getDstAsset()
  {
    return $this->dstAsset;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setSrcAsset($srcAsset)
  {
    $this->srcAsset = $srcAsset;
  }
  
  public function getSrcAsset()
  {
    return $this->srcAsset;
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


class_alias(Relation::class, 'Google_Service_MigrationCenterAPI_Relation');
