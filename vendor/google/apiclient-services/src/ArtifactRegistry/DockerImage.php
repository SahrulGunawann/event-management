<?php


namespace Google\Service\ArtifactRegistry;

class DockerImage extends \Google\Collection
{
  protected $collection_key = 'tags';
  
  public $artifactType;
  
  public $buildTime;
  protected $imageManifestsType = ImageManifest::class;
  protected $imageManifestsDataType = 'array';
  
  public $imageSizeBytes;
  
  public $mediaType;
  
  public $name;
  
  public $tags;
  
  public $updateTime;
  
  public $uploadTime;
  
  public $uri;

  
  public function setArtifactType($artifactType)
  {
    $this->artifactType = $artifactType;
  }
  
  public function getArtifactType()
  {
    return $this->artifactType;
  }
  
  public function setBuildTime($buildTime)
  {
    $this->buildTime = $buildTime;
  }
  
  public function getBuildTime()
  {
    return $this->buildTime;
  }
  
  public function setImageManifests($imageManifests)
  {
    $this->imageManifests = $imageManifests;
  }
  
  public function getImageManifests()
  {
    return $this->imageManifests;
  }
  
  public function setImageSizeBytes($imageSizeBytes)
  {
    $this->imageSizeBytes = $imageSizeBytes;
  }
  
  public function getImageSizeBytes()
  {
    return $this->imageSizeBytes;
  }
  
  public function setMediaType($mediaType)
  {
    $this->mediaType = $mediaType;
  }
  
  public function getMediaType()
  {
    return $this->mediaType;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setTags($tags)
  {
    $this->tags = $tags;
  }
  
  public function getTags()
  {
    return $this->tags;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
  
  public function setUploadTime($uploadTime)
  {
    $this->uploadTime = $uploadTime;
  }
  
  public function getUploadTime()
  {
    return $this->uploadTime;
  }
  
  public function setUri($uri)
  {
    $this->uri = $uri;
  }
  
  public function getUri()
  {
    return $this->uri;
  }
}


class_alias(DockerImage::class, 'Google_Service_ArtifactRegistry_DockerImage');
