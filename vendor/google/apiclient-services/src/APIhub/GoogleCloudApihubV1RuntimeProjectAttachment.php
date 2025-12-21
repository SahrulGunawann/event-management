<?php


namespace Google\Service\APIhub;

class GoogleCloudApihubV1RuntimeProjectAttachment extends \Google\Model
{
  
  public $createTime;
  
  public $name;
  
  public $runtimeProject;

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setRuntimeProject($runtimeProject)
  {
    $this->runtimeProject = $runtimeProject;
  }
  
  public function getRuntimeProject()
  {
    return $this->runtimeProject;
  }
}


class_alias(GoogleCloudApihubV1RuntimeProjectAttachment::class, 'Google_Service_APIhub_GoogleCloudApihubV1RuntimeProjectAttachment');
