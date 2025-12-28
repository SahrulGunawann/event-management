<?php


namespace Google\Service\TagManager;

class PublishContainerVersionResponse extends \Google\Model
{
  
  public $compilerError;
  protected $containerVersionType = ContainerVersion::class;
  protected $containerVersionDataType = '';

  
  public function setCompilerError($compilerError)
  {
    $this->compilerError = $compilerError;
  }
  
  public function getCompilerError()
  {
    return $this->compilerError;
  }
  
  public function setContainerVersion(ContainerVersion $containerVersion)
  {
    $this->containerVersion = $containerVersion;
  }
  
  public function getContainerVersion()
  {
    return $this->containerVersion;
  }
}


class_alias(PublishContainerVersionResponse::class, 'Google_Service_TagManager_PublishContainerVersionResponse');
