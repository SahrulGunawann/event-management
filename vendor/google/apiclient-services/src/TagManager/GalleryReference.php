<?php


namespace Google\Service\TagManager;

class GalleryReference extends \Google\Model
{
  
  public $galleryTemplateId;
  
  public $host;
  
  public $isModified;
  
  public $owner;
  
  public $repository;
  
  public $signature;
  
  public $templateDeveloperId;
  
  public $version;

  
  public function setGalleryTemplateId($galleryTemplateId)
  {
    $this->galleryTemplateId = $galleryTemplateId;
  }
  
  public function getGalleryTemplateId()
  {
    return $this->galleryTemplateId;
  }
  
  public function setHost($host)
  {
    $this->host = $host;
  }
  
  public function getHost()
  {
    return $this->host;
  }
  
  public function setIsModified($isModified)
  {
    $this->isModified = $isModified;
  }
  
  public function getIsModified()
  {
    return $this->isModified;
  }
  
  public function setOwner($owner)
  {
    $this->owner = $owner;
  }
  
  public function getOwner()
  {
    return $this->owner;
  }
  
  public function setRepository($repository)
  {
    $this->repository = $repository;
  }
  
  public function getRepository()
  {
    return $this->repository;
  }
  
  public function setSignature($signature)
  {
    $this->signature = $signature;
  }
  
  public function getSignature()
  {
    return $this->signature;
  }
  
  public function setTemplateDeveloperId($templateDeveloperId)
  {
    $this->templateDeveloperId = $templateDeveloperId;
  }
  
  public function getTemplateDeveloperId()
  {
    return $this->templateDeveloperId;
  }
  
  public function setVersion($version)
  {
    $this->version = $version;
  }
  
  public function getVersion()
  {
    return $this->version;
  }
}


class_alias(GalleryReference::class, 'Google_Service_TagManager_GalleryReference');
