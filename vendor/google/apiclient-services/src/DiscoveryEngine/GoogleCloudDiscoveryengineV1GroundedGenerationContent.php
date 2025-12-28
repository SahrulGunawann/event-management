<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1GroundedGenerationContent extends \Google\Collection
{
  protected $collection_key = 'parts';
  protected $partsType = GoogleCloudDiscoveryengineV1GroundedGenerationContentPart::class;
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


class_alias(GoogleCloudDiscoveryengineV1GroundedGenerationContent::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1GroundedGenerationContent');
