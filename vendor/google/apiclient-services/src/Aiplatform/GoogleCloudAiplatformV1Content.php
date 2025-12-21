<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1Content extends \Google\Collection
{
  protected $collection_key = 'parts';
  protected $partsType = GoogleCloudAiplatformV1Part::class;
  protected $partsDataType = 'array';
  
  public $role;

  
  public function setParts($parts)
  {
    $this->parts = $parts;
  }
  
  public function getParts()
  {
    return $this->parts;
  }
  
  public function setRole($role)
  {
    $this->role = $role;
  }
  
  public function getRole()
  {
    return $this->role;
  }
}


class_alias(GoogleCloudAiplatformV1Content::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1Content');
