<?php


namespace Google\Service\WorkspaceEvents;

class Artifact extends \Google\Collection
{
  protected $collection_key = 'parts';
  
  public $artifactId;
  
  public $description;
  
  public $extensions;
  
  public $metadata;
  
  public $name;
  protected $partsType = Part::class;
  protected $partsDataType = 'array';

  
  public function setArtifactId($artifactId)
  {
    $this->artifactId = $artifactId;
  }
  
  public function getArtifactId()
  {
    return $this->artifactId;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setExtensions($extensions)
  {
    $this->extensions = $extensions;
  }
  
  public function getExtensions()
  {
    return $this->extensions;
  }
  
  public function setMetadata($metadata)
  {
    $this->metadata = $metadata;
  }
  
  public function getMetadata()
  {
    return $this->metadata;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setParts($parts)
  {
    $this->parts = $parts;
  }
  
  public function getParts()
  {
    return $this->parts;
  }
}


class_alias(Artifact::class, 'Google_Service_WorkspaceEvents_Artifact');
