<?php


namespace Google\Service\OSConfig;

class OSPolicyResourceFileResource extends \Google\Model
{
  
  public const STATE_DESIRED_STATE_UNSPECIFIED = 'DESIRED_STATE_UNSPECIFIED';
  
  public const STATE_PRESENT = 'PRESENT';
  
  public const STATE_ABSENT = 'ABSENT';
  
  public const STATE_CONTENTS_MATCH = 'CONTENTS_MATCH';
  
  public $content;
  protected $fileType = OSPolicyResourceFile::class;
  protected $fileDataType = '';
  
  public $path;
  
  public $permissions;
  
  public $state;

  
  public function setContent($content)
  {
    $this->content = $content;
  }
  
  public function getContent()
  {
    return $this->content;
  }
  
  public function setFile(OSPolicyResourceFile $file)
  {
    $this->file = $file;
  }
  
  public function getFile()
  {
    return $this->file;
  }
  
  public function setPath($path)
  {
    $this->path = $path;
  }
  
  public function getPath()
  {
    return $this->path;
  }
  
  public function setPermissions($permissions)
  {
    $this->permissions = $permissions;
  }
  
  public function getPermissions()
  {
    return $this->permissions;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
}


class_alias(OSPolicyResourceFileResource::class, 'Google_Service_OSConfig_OSPolicyResourceFileResource');
