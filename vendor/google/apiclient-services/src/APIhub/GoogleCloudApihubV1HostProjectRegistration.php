<?php


namespace Google\Service\APIhub;

class GoogleCloudApihubV1HostProjectRegistration extends \Google\Model
{
  
  public $createTime;
  
  public $gcpProject;
  
  public $name;

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setGcpProject($gcpProject)
  {
    $this->gcpProject = $gcpProject;
  }
  
  public function getGcpProject()
  {
    return $this->gcpProject;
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


class_alias(GoogleCloudApihubV1HostProjectRegistration::class, 'Google_Service_APIhub_GoogleCloudApihubV1HostProjectRegistration');
