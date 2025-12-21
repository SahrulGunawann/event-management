<?php


namespace Google\Service\OSConfig;

class OSPolicyResource extends \Google\Model
{
  protected $execType = OSPolicyResourceExecResource::class;
  protected $execDataType = '';
  protected $fileType = OSPolicyResourceFileResource::class;
  protected $fileDataType = '';
  
  public $id;
  protected $pkgType = OSPolicyResourcePackageResource::class;
  protected $pkgDataType = '';
  protected $repositoryType = OSPolicyResourceRepositoryResource::class;
  protected $repositoryDataType = '';

  
  public function setExec(OSPolicyResourceExecResource $exec)
  {
    $this->exec = $exec;
  }
  
  public function getExec()
  {
    return $this->exec;
  }
  
  public function setFile(OSPolicyResourceFileResource $file)
  {
    $this->file = $file;
  }
  
  public function getFile()
  {
    return $this->file;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setPkg(OSPolicyResourcePackageResource $pkg)
  {
    $this->pkg = $pkg;
  }
  
  public function getPkg()
  {
    return $this->pkg;
  }
  
  public function setRepository(OSPolicyResourceRepositoryResource $repository)
  {
    $this->repository = $repository;
  }
  
  public function getRepository()
  {
    return $this->repository;
  }
}


class_alias(OSPolicyResource::class, 'Google_Service_OSConfig_OSPolicyResource');
