<?php


namespace Google\Service\ArtifactRegistry;

class UploadKfpArtifactRequest extends \Google\Collection
{
  protected $collection_key = 'tags';
  
  public $description;
  
  public $tags;

  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setTags($tags)
  {
    $this->tags = $tags;
  }
  
  public function getTags()
  {
    return $this->tags;
  }
}


class_alias(UploadKfpArtifactRequest::class, 'Google_Service_ArtifactRegistry_UploadKfpArtifactRequest');
