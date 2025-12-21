<?php


namespace Google\Service\AIPlatformNotebooks;

class Environment extends \Google\Model
{
  protected $containerImageType = ContainerImage::class;
  protected $containerImageDataType = '';
  public $containerImage;
  
  public $createTime;
  
  public $description;
  
  public $displayName;
  
  public $name;
  
  public $postStartupScript;
  protected $vmImageType = VmImage::class;
  protected $vmImageDataType = '';
  public $vmImage;

  
  public function setContainerImage(ContainerImage $containerImage)
  {
    $this->containerImage = $containerImage;
  }
  
  public function getContainerImage()
  {
    return $this->containerImage;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPostStartupScript($postStartupScript)
  {
    $this->postStartupScript = $postStartupScript;
  }
  
  public function getPostStartupScript()
  {
    return $this->postStartupScript;
  }
  
  public function setVmImage(VmImage $vmImage)
  {
    $this->vmImage = $vmImage;
  }
  
  public function getVmImage()
  {
    return $this->vmImage;
  }
}


class_alias(Environment::class, 'Google_Service_AIPlatformNotebooks_Environment');
