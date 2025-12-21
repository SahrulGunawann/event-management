<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1ChunkStructuredContent extends \Google\Model
{
  
  public const STRUCTURE_TYPE_STRUCTURE_TYPE_UNSPECIFIED = 'STRUCTURE_TYPE_UNSPECIFIED';
  
  public const STRUCTURE_TYPE_SHAREHOLDER_STRUCTURE = 'SHAREHOLDER_STRUCTURE';
  
  public const STRUCTURE_TYPE_SIGNATURE_STRUCTURE = 'SIGNATURE_STRUCTURE';
  
  public const STRUCTURE_TYPE_CHECKBOX_STRUCTURE = 'CHECKBOX_STRUCTURE';
  
  public $content;
  
  public $structureType;

  
  public function setContent($content)
  {
    $this->content = $content;
  }
  
  public function getContent()
  {
    return $this->content;
  }
  
  public function setStructureType($structureType)
  {
    $this->structureType = $structureType;
  }
  
  public function getStructureType()
  {
    return $this->structureType;
  }
}


class_alias(GoogleCloudDiscoveryengineV1ChunkStructuredContent::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1ChunkStructuredContent');
