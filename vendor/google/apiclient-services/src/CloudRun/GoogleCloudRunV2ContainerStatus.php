<?php


namespace Google\Service\CloudRun;

class GoogleCloudRunV2ContainerStatus extends \Google\Model
{
  
  public $imageDigest;
  
  public $name;

  
  public function setImageDigest($imageDigest)
  {
    $this->imageDigest = $imageDigest;
  }
  
  public function getImageDigest()
  {
    return $this->imageDigest;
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


class_alias(GoogleCloudRunV2ContainerStatus::class, 'Google_Service_CloudRun_GoogleCloudRunV2ContainerStatus');
