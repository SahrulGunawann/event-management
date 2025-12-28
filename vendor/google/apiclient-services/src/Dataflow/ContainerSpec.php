<?php


namespace Google\Service\Dataflow;

class ContainerSpec extends \Google\Model
{
  protected $defaultEnvironmentType = FlexTemplateRuntimeEnvironment::class;
  protected $defaultEnvironmentDataType = '';
  
  public $image;
  
  public $imageRepositoryCertPath;
  
  public $imageRepositoryPasswordSecretId;
  
  public $imageRepositoryUsernameSecretId;
  protected $metadataType = TemplateMetadata::class;
  protected $metadataDataType = '';
  protected $sdkInfoType = SDKInfo::class;
  protected $sdkInfoDataType = '';

  
  public function setDefaultEnvironment(FlexTemplateRuntimeEnvironment $defaultEnvironment)
  {
    $this->defaultEnvironment = $defaultEnvironment;
  }
  
  public function getDefaultEnvironment()
  {
    return $this->defaultEnvironment;
  }
  
  public function setImage($image)
  {
    $this->image = $image;
  }
  
  public function getImage()
  {
    return $this->image;
  }
  
  public function setImageRepositoryCertPath($imageRepositoryCertPath)
  {
    $this->imageRepositoryCertPath = $imageRepositoryCertPath;
  }
  
  public function getImageRepositoryCertPath()
  {
    return $this->imageRepositoryCertPath;
  }
  
  public function setImageRepositoryPasswordSecretId($imageRepositoryPasswordSecretId)
  {
    $this->imageRepositoryPasswordSecretId = $imageRepositoryPasswordSecretId;
  }
  
  public function getImageRepositoryPasswordSecretId()
  {
    return $this->imageRepositoryPasswordSecretId;
  }
  
  public function setImageRepositoryUsernameSecretId($imageRepositoryUsernameSecretId)
  {
    $this->imageRepositoryUsernameSecretId = $imageRepositoryUsernameSecretId;
  }
  
  public function getImageRepositoryUsernameSecretId()
  {
    return $this->imageRepositoryUsernameSecretId;
  }
  
  public function setMetadata(TemplateMetadata $metadata)
  {
    $this->metadata = $metadata;
  }
  
  public function getMetadata()
  {
    return $this->metadata;
  }
  
  public function setSdkInfo(SDKInfo $sdkInfo)
  {
    $this->sdkInfo = $sdkInfo;
  }
  
  public function getSdkInfo()
  {
    return $this->sdkInfo;
  }
}


class_alias(ContainerSpec::class, 'Google_Service_Dataflow_ContainerSpec');
