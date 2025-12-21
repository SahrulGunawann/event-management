<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1SchemaSchemaProperty extends \Google\Model
{
  
  public $createTime;
  
  public $custom;
  
  public $type;

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setCustom($custom)
  {
    $this->custom = $custom;
  }
  
  public function getCustom()
  {
    return $this->custom;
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


class_alias(GoogleCloudApigeeV1SchemaSchemaProperty::class, 'Google_Service_Apigee_GoogleCloudApigeeV1SchemaSchemaProperty');
