<?php


namespace Google\Service\BigLakeService;

class Table extends \Google\Model
{
  
  public const TYPE_TYPE_UNSPECIFIED = 'TYPE_UNSPECIFIED';
  
  public const TYPE_HIVE = 'HIVE';
  
  public $createTime;
  
  public $deleteTime;
  
  public $etag;
  
  public $expireTime;
  protected $hiveOptionsType = HiveTableOptions::class;
  protected $hiveOptionsDataType = '';
  
  public $name;
  
  public $type;
  
  public $updateTime;

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDeleteTime($deleteTime)
  {
    $this->deleteTime = $deleteTime;
  }
  
  public function getDeleteTime()
  {
    return $this->deleteTime;
  }
  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
  }
  
  public function setExpireTime($expireTime)
  {
    $this->expireTime = $expireTime;
  }
  
  public function getExpireTime()
  {
    return $this->expireTime;
  }
  
  public function setHiveOptions(HiveTableOptions $hiveOptions)
  {
    $this->hiveOptions = $hiveOptions;
  }
  
  public function getHiveOptions()
  {
    return $this->hiveOptions;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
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


class_alias(Table::class, 'Google_Service_BigLakeService_Table');
