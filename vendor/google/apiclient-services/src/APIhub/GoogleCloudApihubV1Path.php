<?php


namespace Google\Service\APIhub;

class GoogleCloudApihubV1Path extends \Google\Model
{
  
  public $description;
  
  public $path;

  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setPath($path)
  {
    $this->path = $path;
  }
  
  public function getPath()
  {
    return $this->path;
  }
}


class_alias(GoogleCloudApihubV1Path::class, 'Google_Service_APIhub_GoogleCloudApihubV1Path');
