<?php


namespace Google\Service\ApigeeRegistry;

class TagApiDeploymentRevisionRequest extends \Google\Model
{
  
  public $tag;

  
  public function setTag($tag)
  {
    $this->tag = $tag;
  }
  
  public function getTag()
  {
    return $this->tag;
  }
}


class_alias(TagApiDeploymentRevisionRequest::class, 'Google_Service_ApigeeRegistry_TagApiDeploymentRevisionRequest');
