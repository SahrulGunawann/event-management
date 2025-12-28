<?php


namespace Google\Service\AIPlatformNotebooks;

class ContainerImage extends \Google\Model
{
  
  public $repository;
  
  public $tag;

  
  public function setRepository($repository)
  {
    $this->repository = $repository;
  }
  
  public function getRepository()
  {
    return $this->repository;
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


class_alias(ContainerImage::class, 'Google_Service_AIPlatformNotebooks_ContainerImage');
