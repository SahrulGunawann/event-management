<?php


namespace Google\Service\ArtifactRegistry;

class Attachment extends \Google\Collection
{
  protected $collection_key = 'files';
  
  public $annotations;
  
  public $attachmentNamespace;
  
  public $createTime;
  
  public $files;
  
  public $name;
  
  public $ociVersionName;
  
  public $target;
  
  public $type;
  
  public $updateTime;

  
  public function setAnnotations($annotations)
  {
    $this->annotations = $annotations;
  }
  
  public function getAnnotations()
  {
    return $this->annotations;
  }
  
  public function setAttachmentNamespace($attachmentNamespace)
  {
    $this->attachmentNamespace = $attachmentNamespace;
  }
  
  public function getAttachmentNamespace()
  {
    return $this->attachmentNamespace;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setFiles($files)
  {
    $this->files = $files;
  }
  
  public function getFiles()
  {
    return $this->files;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setOciVersionName($ociVersionName)
  {
    $this->ociVersionName = $ociVersionName;
  }
  
  public function getOciVersionName()
  {
    return $this->ociVersionName;
  }
  
  public function setTarget($target)
  {
    $this->target = $target;
  }
  
  public function getTarget()
  {
    return $this->target;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
}


class_alias(Attachment::class, 'Google_Service_ArtifactRegistry_Attachment');
