<?php


namespace Google\Service\CloudRun;

class GoogleCloudRunV2ServiceMesh extends \Google\Model
{
  
  public $mesh;

  
  public function setMesh($mesh)
  {
    $this->mesh = $mesh;
  }
  
  public function getMesh()
  {
    return $this->mesh;
  }
}


class_alias(GoogleCloudRunV2ServiceMesh::class, 'Google_Service_CloudRun_GoogleCloudRunV2ServiceMesh');
