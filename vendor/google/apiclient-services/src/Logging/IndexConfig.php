<?php


namespace Google\Service\Logging;

class IndexConfig extends \Google\Model
{
  
  public const TYPE_INDEX_TYPE_UNSPECIFIED = 'INDEX_TYPE_UNSPECIFIED';
  
  public const TYPE_INDEX_TYPE_STRING = 'INDEX_TYPE_STRING';
  
  public const TYPE_INDEX_TYPE_INTEGER = 'INDEX_TYPE_INTEGER';
  
  public $createTime;
  
  public $fieldPath;
  
  public $type;

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setFieldPath($fieldPath)
  {
    $this->fieldPath = $fieldPath;
  }
  
  public function getFieldPath()
  {
    return $this->fieldPath;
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


class_alias(IndexConfig::class, 'Google_Service_Logging_IndexConfig');
