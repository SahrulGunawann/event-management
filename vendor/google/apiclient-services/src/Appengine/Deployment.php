<?php


namespace Google\Service\Appengine;

class Deployment extends \Google\Model
{
  protected $cloudBuildOptionsType = CloudBuildOptions::class;
  protected $cloudBuildOptionsDataType = '';
  protected $containerType = ContainerInfo::class;
  protected $containerDataType = '';
  protected $filesType = FileInfo::class;
  protected $filesDataType = 'map';
  protected $zipType = ZipInfo::class;
  protected $zipDataType = '';

  
  public function setCloudBuildOptions(CloudBuildOptions $cloudBuildOptions)
  {
    $this->cloudBuildOptions = $cloudBuildOptions;
  }
  
  public function getCloudBuildOptions()
  {
    return $this->cloudBuildOptions;
  }
  
  public function setContainer(ContainerInfo $container)
  {
    $this->container = $container;
  }
  
  public function getContainer()
  {
    return $this->container;
  }
  
  public function setFiles($files)
  {
    $this->files = $files;
  }
  
  public function getFiles()
  {
    return $this->files;
  }
  
  public function setZip(ZipInfo $zip)
  {
    $this->zip = $zip;
  }
  
  public function getZip()
  {
    return $this->zip;
  }
}


class_alias(Deployment::class, 'Google_Service_Appengine_Deployment');
