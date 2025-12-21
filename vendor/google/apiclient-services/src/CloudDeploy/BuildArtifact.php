<?php


namespace Google\Service\CloudDeploy;

class BuildArtifact extends \Google\Model
{
  
  public $image;
  
  public $tag;

  
  public function setImage($image)
  {
    $this->image = $image;
  }
  
  public function getImage()
  {
    return $this->image;
  }
  
  public function setTag($tag)
  {
    $this->tag = $tag;
  }
  
  public function getTag()
  {
    return $this->tag;
  }
}


class_alias(BuildArtifact::class, 'Google_Service_CloudDeploy_BuildArtifact');
