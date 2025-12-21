<?php


namespace Google\Service\ArtifactRegistry;

class ListDockerImagesResponse extends \Google\Collection
{
  protected $collection_key = 'dockerImages';
  protected $dockerImagesType = DockerImage::class;
  protected $dockerImagesDataType = 'array';
  
  public $nextPageToken;

  
  public function setDockerImages($dockerImages)
  {
    $this->dockerImages = $dockerImages;
  }
  
  public function getDockerImages()
  {
    return $this->dockerImages;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
}


class_alias(ListDockerImagesResponse::class, 'Google_Service_ArtifactRegistry_ListDockerImagesResponse');
